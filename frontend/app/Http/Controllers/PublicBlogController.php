<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Services\BlogSeoService;
use Inertia\Inertia;
use Inertia\Response;

class PublicBlogController extends Controller
{
    public function __construct(private readonly BlogSeoService $seo)
    {
    }

    public function index(): Response
    {
        $seo = $this->seo->forIndex();

        return Inertia::render('Blog', [
            'seo' => $seo,
        ])->withViewData('seo', $seo);
    }

    public function show(string $slug): Response
    {
        $post = BlogPost::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->with(['category', 'ratings', 'comments'])
            ->firstOrFail();

        $seo = $this->seo->forPost($post);

        return Inertia::render('BlogDetails', [
            'slug' => $post->slug,
            'seo' => $seo,
        ])->withViewData('seo', $seo);
    }
}
