<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Profile;
use App\Models\SiteSetting;

/**
 * Builds the complete SEO payload (title, meta, Open Graph, Twitter card and
 * JSON-LD) for the public journal pages.
 *
 * The exact same array is sent to the Blade root view (crawler-first HTML)
 * and to Inertia as the "seo" prop (client-side SPA navigation), so the head
 * tags never drift between server render and hydration.
 */
class BlogSeoService
{
    /**
     * SEO payload for the /blog index.
     *
     * @return array<string, mixed>
     */
    public function forIndex(): array
    {
        $profile = Profile::current();
        $settings = SiteSetting::current();
        $base = $this->baseUrl();
        $brand = $this->brandName($profile, $settings);
        $subtitle = trim((string) ($settings->section_subtitles['blog'] ?? ''));
        $description = trim((string) ($settings->meta['description'] ?? ''));

        if ($description === '') {
            $description = $subtitle !== ''
                ? $subtitle
                : 'Practical articles on Laravel, Vue, AI engineering and modern web development by '.$brand.'.';
        }

        $title = 'Blog - '.$brand;
        $canonical = $base.'/blog';
        $personId = $base.'/#person';

        $latestPosts = BlogPost::query()
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(12)
            ->get(['slug', 'title', 'cover', 'published_at']);

        $metaImage = $this->absoluteUrl($settings->meta['og_image'] ?? '', $base);
        $imageWidth = null;
        $imageHeight = null;

        if ($metaImage === null) {
            $metaImage = $this->absoluteUrl((string) ($latestPosts->first()?->cover ?? ''), $base);
            if ($metaImage !== null) {
                $imageWidth = 1200;
                $imageHeight = 630;
            }
        }

        $imageAlt = $metaImage !== null ? $title.' - latest articles' : null;

        $person = $this->personSchema($profile, $base, $personId);

        $blogSchema = $this->clean([
            '@context' => 'https://schema.org',
            '@type' => 'Blog',
            '@id' => $canonical.'#blog',
            'name' => $title,
            'description' => $description,
            'url' => $canonical,
            'inLanguage' => 'en-US',
            'publisher' => [
                '@type' => 'Person',
                '@id' => $personId,
                'name' => $profile->name,
                'url' => $base.'/',
            ],
            'isPartOf' => [
                '@type' => 'WebSite',
                '@id' => $base.'/#website',
                'url' => $base.'/',
                'name' => $brand,
            ],
            'blogPost' => $latestPosts->map(fn (BlogPost $post) => $this->clean([
                '@type' => 'BlogPosting',
                'headline' => $post->title,
                'url' => $base.'/blog/'.$post->slug,
                'datePublished' => $post->published_at?->toIso8601String(),
                'image' => $this->absoluteUrl((string) ($post->cover ?? ''), $base),
            ]))->values()->all(),
        ]);

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            '@id' => $canonical.'#breadcrumb',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => $base.'/',
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'Blog',
                    'item' => $canonical,
                ],
            ],
        ];

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            'site_name' => $brand,
            'locale' => 'en_US',
            'og' => [
                'type' => 'website',
                'title' => $title,
                'description' => $description,
                'url' => $canonical,
                'image' => $metaImage,
                'image_width' => $imageWidth,
                'image_height' => $imageHeight,
                'image_alt' => $imageAlt,
            ],
            'twitter' => [
                'card' => 'summary_large_image',
                'title' => $title,
                'description' => $description,
                'image' => $metaImage,
                'image_alt' => $imageAlt,
            ],
            'article' => null,
            'schemas' => [
                ['key' => 'blog-jsonld', 'json' => $this->encodeSchema($blogSchema)],
                ['key' => 'breadcrumb-jsonld', 'json' => $this->encodeSchema($breadcrumbSchema)],
                ['key' => 'person-jsonld', 'json' => $this->encodeSchema($person)],
            ],
        ];
    }

    /**
     * SEO payload for a single published article.
     *
     * @return array<string, mixed>
     */
    public function forPost(BlogPost $post): array
    {
        $profile = Profile::current();
        $settings = SiteSetting::current();
        $base = $this->baseUrl();
        $brand = $this->brandName($profile, $settings);
        $category = $post->relationLoaded('category') ? $post->category : $post->category()->first();
        $categoryLabel = trim((string) ($category?->label ?? ''));

        $canonical = $base.'/blog/'.$post->slug;
        $title = $post->title.' - '.$brand;
        $description = trim((string) ($post->excerpt ?? ''));

        if ($description === '') {
            $description = trim((string) ($settings->meta['description'] ?? ''));
        }

        $coverUrl = $this->absoluteUrl((string) ($post->cover ?? ''), $base);
        $imageAlt = $coverUrl !== null ? $post->title.' - cover image' : null;

        $published = $post->published_at ?? $post->created_at;
        $modified = $post->updated_at ?? $published;
        $publishedIso = $published?->toIso8601String();
        $modifiedIso = $modified?->toIso8601String();

        $tags = array_values(array_map('strval', $post->tags ?? []));
        $personId = $base.'/#person';
        $person = $this->personSchema($profile, $base, $personId);

        $rating = $post->ratingPayload();
        $commentCount = $post->approvedComments()->count();
        $wordCount = $this->wordCountFromSections($post->sections ?? []);

        $articleSchema = $this->clean([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            '@id' => $canonical.'#article',
            'headline' => $post->title,
            'description' => $description,
            'image' => $coverUrl,
            'datePublished' => $publishedIso,
            'dateModified' => $modifiedIso,
            'author' => [
                '@type' => 'Person',
                '@id' => $personId,
                'name' => $post->author,
                'url' => $profile->github_url ?: ($profile->linkedin_url ?: $base.'/'),
            ],
            'publisher' => [
                '@type' => 'Person',
                '@id' => $personId,
                'name' => $profile->name,
                'url' => $base.'/',
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $canonical,
            ],
            'url' => $canonical,
            'keywords' => implode(', ', $tags),
            'articleSection' => $categoryLabel,
            'wordCount' => $wordCount > 0 ? $wordCount : null,
            'timeRequired' => 'PT'.max(1, (int) $post->read_time).'M',
            'inLanguage' => 'en-US',
            'isAccessibleForFree' => true,
            'commentCount' => $commentCount,
            'aggregateRating' => $rating['count'] > 0 ? [
                '@type' => 'AggregateRating',
                'ratingValue' => round((float) $rating['average'], 1),
                'reviewCount' => (int) $rating['count'],
                'bestRating' => 5,
                'worstRating' => 1,
            ] : null,
        ]);

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            '@id' => $canonical.'#breadcrumb',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => $base.'/',
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'Blog',
                    'item' => $base.'/blog',
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $post->title,
                    'item' => $canonical,
                ],
            ],
        ];

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            'site_name' => $brand,
            'locale' => 'en_US',
            'og' => [
                'type' => 'article',
                'title' => $post->title,
                'description' => $description,
                'url' => $canonical,
                'image' => $coverUrl,
                'image_width' => $coverUrl !== null ? 1200 : null,
                'image_height' => $coverUrl !== null ? 630 : null,
                'image_alt' => $imageAlt,
            ],
            'twitter' => [
                'card' => 'summary_large_image',
                'title' => $post->title,
                'description' => $description,
                'image' => $coverUrl,
                'image_alt' => $imageAlt,
            ],
            'article' => [
                'published_time' => $publishedIso,
                'modified_time' => $modifiedIso,
                'author' => $post->author,
                'section' => $categoryLabel,
                'tags' => $tags,
            ],
            'schemas' => [
                ['key' => 'article-jsonld', 'json' => $this->encodeSchema($articleSchema)],
                ['key' => 'breadcrumb-jsonld', 'json' => $this->encodeSchema($breadcrumbSchema)],
                ['key' => 'person-jsonld', 'json' => $this->encodeSchema($person)],
            ],
        ];
    }

    /**
     * Count readable words in the article blocks (code snippets excluded).
     *
     * @param  array<int, mixed>  $sections
     */
    public function wordCountFromSections(array $sections): int
    {
        $chunks = [];

        foreach ($sections as $block) {
            if (! is_array($block)) {
                continue;
            }

            $type = (string) ($block['type'] ?? '');

            if (in_array($type, ['paragraph', 'heading', 'quote'], true)) {
                $chunks[] = (string) ($block['text'] ?? '');
            } elseif ($type === 'callout') {
                $chunks[] = (string) ($block['title'] ?? '');
                $chunks[] = (string) ($block['text'] ?? '');
            } elseif ($type === 'list') {
                foreach ((array) ($block['items'] ?? []) as $item) {
                    $chunks[] = (string) $item;
                }
            } elseif ($type === 'image') {
                $chunks[] = (string) ($block['caption'] ?? '');
                $chunks[] = (string) ($block['alt'] ?? '');
            }
        }

        $count = 0;
        foreach ($chunks as $chunk) {
            $count += (int) preg_match_all("/[A-Za-z0-9]+(?:['\x{2019}-][A-Za-z0-9]+)*/u", $chunk);
        }

        return $count;
    }

    /**
     * @return array<string, mixed>
     */
    private function personSchema(Profile $profile, string $base, string $personId): array
    {
        $sameAs = array_values(array_filter(
            [$profile->github_url, $profile->linkedin_url],
            fn (string $url) => $url !== '',
        ));

        return $this->clean([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            '@id' => $personId,
            'name' => $profile->name,
            'url' => $base.'/',
            'jobTitle' => $profile->role,
            'image' => $this->absoluteUrl($profile->photo_url, $base),
            'sameAs' => $sameAs,
        ]);
    }

    private function baseUrl(): string
    {
        return rtrim(url('/'), '/');
    }

    private function brandName(Profile $profile, SiteSetting $settings): string
    {
        $siteTitle = trim((string) ($settings->meta['site_title'] ?? ''));

        if ($siteTitle !== '') {
            $brand = trim(explode(' - ', $siteTitle)[0] ?? '');
            if ($brand !== '') {
                return $brand;
            }
        }

        return trim((string) $profile->name) ?: 'Portfolio';
    }

    private function absoluteUrl(?string $path, string $base): ?string
    {
        $value = trim((string) $path);

        if ($value === '') {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $value) === 1) {
            return $value;
        }

        if (str_starts_with($value, '//')) {
            return 'https:'.$value;
        }

        return $base.'/'.ltrim($value, '/');
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function clean(array $data): array
    {
        return array_filter(
            $data,
            fn ($value) => $value !== null && $value !== '' && $value !== [],
        );
    }

    /**
     * Encode JSON-LD exactly like the frontend helper (JSON.stringify with
     * "<" escaped) so server-rendered and hydrated tags stay identical.
     *
     * @param  array<string, mixed>  $data
     */
    private function encodeSchema(array $data): string
    {
        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        return str_replace('<', '\u003c', $json);
    }
}
