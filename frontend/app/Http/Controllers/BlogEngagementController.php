<?php

namespace App\Http\Controllers;

use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\BlogPostView;
use App\Models\BlogRating;
use App\Support\VisitorToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class BlogEngagementController extends Controller
{
    public function engagement(Request $request, string $slug): JsonResponse
    {
        $visitor = VisitorToken::fromRequest($request);
        $post = $this->findPost($slug);
        $post->load(['ratings', 'comments']);
        $rating = $post->ratingPayload($visitor);

        return response()->json([
            'views' => (int) $post->views,
            'rating' => Arr::only($rating, ['average', 'count', 'distribution']),
            'userRating' => $rating['userRating'],
            'comments' => $post->approvedComments()
                ->map(fn (BlogComment $comment) => $comment->toSiteArray($visitor))
                ->values()
                ->all(),
        ]);
    }

    public function view(Request $request, string $slug): JsonResponse
    {
        $visitor = VisitorToken::fromRequest($request);
        $post = $this->findPost($slug);

        $recorded = BlogPostView::query()->firstOrCreate([
            'blog_post_id' => $post->id,
            'visitor_token' => $visitor,
        ]);

        if ($recorded->wasRecentlyCreated) {
            $post->increment('views');
        }

        return response()->json([
            'views' => (int) $post->refresh()->views,
        ]);
    }

    public function rate(Request $request, string $slug): JsonResponse
    {
        $visitor = VisitorToken::fromRequest($request);
        $post = $this->findPost($slug);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        BlogRating::query()->updateOrCreate(
            ['blog_post_id' => $post->id, 'visitor_token' => $visitor],
            ['rating' => (int) $validated['rating']],
        );

        $post->load('ratings');
        $rating = $post->ratingPayload($visitor);

        return response()->json([
            'rating' => Arr::only($rating, ['average', 'count', 'distribution']),
            'userRating' => $rating['userRating'],
        ]);
    }

    public function storeComment(Request $request, string $slug): JsonResponse
    {
        $visitor = VisitorToken::fromRequest($request);
        $post = $this->findPost($slug);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:40'],
            'text' => ['required', 'string', 'min:4', 'max:800'],
        ], [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Name must be at least 2 characters.',
            'name.max' => 'Name must be 40 characters or fewer.',
            'text.required' => 'Please write a comment.',
            'text.min' => 'Comment must be at least 4 characters.',
            'text.max' => 'Comment must be 800 characters or fewer.',
        ]);

        $rating = BlogRating::query()
            ->where('blog_post_id', $post->id)
            ->where('visitor_token', $visitor)
            ->value('rating');

        $comment = $post->comments()->create([
            'name' => trim($validated['name']),
            'text' => trim($validated['text']),
            'rating' => $rating !== null ? (int) $rating : null,
            'visitor_token' => $visitor,
            'is_seed' => false,
            'is_approved' => true,
        ]);

        return response()->json([
            'comment' => $comment->toSiteArray($visitor),
        ], 201);
    }

    public function destroyComment(Request $request, string $slug, int $comment): JsonResponse
    {
        $visitor = VisitorToken::fromRequest($request);
        $post = $this->findPost($slug);

        $model = BlogComment::query()
            ->where('blog_post_id', $post->id)
            ->whereKey($comment)
            ->first();

        if (! $model) {
            return response()->json(['message' => 'Comment not found.'], 404);
        }

        if ($model->is_seed || ! is_string($model->visitor_token) || ! hash_equals($model->visitor_token, $visitor)) {
            return response()->json(['message' => 'You can only delete your own comments.'], 403);
        }

        $model->delete();

        return response()->json([
            'removed' => true,
            'id' => (string) $model->id,
        ]);
    }

    private function findPost(string $slug): BlogPost
    {
        return BlogPost::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();
    }
}
