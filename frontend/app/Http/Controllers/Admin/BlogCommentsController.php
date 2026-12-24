<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BlogCommentsController extends Controller
{
    public function index(): Response
    {
        $comments = BlogComment::query()
            ->with('post')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (BlogComment $comment) => $comment->toAdminArray())
            ->all();

        return Inertia::render('Admin/BlogComments', [
            'comments' => $comments,
        ]);
    }

    public function update(Request $request, BlogComment $comment): RedirectResponse
    {
        $validated = $request->validate([
            'is_approved' => ['required', 'boolean'],
        ]);

        $comment->update([
            'is_approved' => (bool) $validated['is_approved'],
        ]);

        return back()->with('success', $comment->is_approved ? 'Comment approved.' : 'Comment hidden from the public thread.');
    }

    public function destroy(BlogComment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}
