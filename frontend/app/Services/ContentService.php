<?php

namespace App\Services;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Education;
use App\Models\Experience;
use App\Models\NavItem;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\Profile;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\Theme;

class ContentService
{
    /**
     * Build the complete public site content payload from the database.
     * Shared with every public Inertia page as the "content" prop.
     *
     * Blog posts ship as lightweight summaries (no article bodies or comment
     * bodies) to keep shared Inertia payloads small. The one article currently
     * open on /blog/{slug} receives its full sections and approved comments.
     *
     * @return array<string, mixed>
     */
    public function payload(?string $currentBlogSlug = null): array
    {
        return [
            'profile' => Profile::current()->toSiteArray(),
            'navItems' => NavItem::query()
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (NavItem $item) => $item->toSiteArray())->all(),
            'socialLinks' => SocialLink::query()
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (SocialLink $link) => $link->toSiteArray())->all(),
            'skillCategories' => SkillCategory::query()
                ->where('is_published', true)
                ->with(['skills' => fn ($query) => $query->where('is_published', true)])
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (SkillCategory $category) => $category->toSiteArray())->all(),
            'services' => Service::query()
                ->where('is_published', true)
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (Service $service) => $service->toSiteArray())->all(),
            'portfolioCategories' => PortfolioCategory::query()
                ->where('is_published', true)
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (PortfolioCategory $category) => $category->toSiteArray())->all(),
            'portfolioItems' => PortfolioItem::query()
                ->where('is_published', true)
                ->with(['categories', 'sections'])
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (PortfolioItem $item) => $item->toSiteArray())->all(),
            'education' => Education::query()
                ->where('is_published', true)
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (Education $item) => $item->toSiteArray())->all(),
            'experience' => Experience::query()
                ->where('is_published', true)
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (Experience $item) => $item->toSiteArray())->all(),
            'blogCategories' => BlogCategory::query()
                ->where('is_published', true)
                ->orderBy('position')->orderBy('id')->get()
                ->map(fn (BlogCategory $category) => $category->toSiteArray())->all(),
            'blogPosts' => $this->blogPosts($currentBlogSlug),
            'theme' => Theme::current()->toSiteArray(),
            'siteSettings' => SiteSetting::current()->toSiteArray(),
        ];
    }

    /**
     * Published blog posts ordered for the journal, with only the active
     * article expanded to its full body.
     *
     * @return array<int, array<string, mixed>>
     */
    private function blogPosts(?string $currentBlogSlug): array
    {
        $posts = BlogPost::query()
            ->where('is_published', true)
            ->with(['category', 'ratings'])
            ->withCount([
                'comments as approved_comments_count' => fn ($query) => $query->where('is_approved', true),
            ])
            ->orderBy('position')
            ->orderBy('id')
            ->get();

        $current = $currentBlogSlug !== null
            ? $posts->firstWhere('slug', $currentBlogSlug)
            : null;

        if ($current) {
            $current->load('comments');
        }

        return $posts
            ->map(fn (BlogPost $post) => $current && $post->is($current)
                ? $post->toSiteArray()
                : $post->toSummaryArray())
            ->values()
            ->all();
    }
}
