<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogPost extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'excerpt',
        'blog_category_id',
        'tags',
        'cover',
        'author',
        'published_at',
        'read_time',
        'views',
        'rating_distribution',
        'sections',
        'is_featured',
        'is_published',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'rating_distribution' => 'array',
            'sections' => 'array',
            'published_at' => 'date',
            'read_time' => 'integer',
            'views' => 'integer',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'position' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(BlogRating::class);
    }

    public function postViews(): HasMany
    {
        return $this->hasMany(BlogPostView::class);
    }

    /**
     * The five baseline star buckets ordered 5★ → 1★.
     *
     * @return array<int, int>
     */
    public function baseDistribution(): array
    {
        $base = array_values(array_map('intval', array_slice(is_array($this->rating_distribution) ? $this->rating_distribution : [], 0, 5)));

        while (count($base) < 5) {
            $base[] = 0;
        }

        return $base;
    }

    /**
     * Baseline distribution plus every persisted visitor rating.
     *
     * @return array<int, int>
     */
    public function ratingDistribution(): array
    {
        $distribution = $this->baseDistribution();
        $ratings = $this->relationLoaded('ratings') ? $this->ratings : $this->ratings()->get(['visitor_token', 'rating']);

        foreach ($ratings as $rating) {
            $index = 5 - (int) $rating->rating;
            if ($index >= 0 && $index <= 4) {
                $distribution[$index]++;
            }
        }

        return $distribution;
    }

    /**
     * Full rating payload for a post, optionally including one visitor's vote.
     *
     * @return array{average: float, count: int, distribution: array<int, int>, userRating: int|null}
     */
    public function ratingPayload(?string $visitor = null): array
    {
        $distribution = $this->baseDistribution();
        $ratings = $this->relationLoaded('ratings') ? $this->ratings : $this->ratings()->get(['visitor_token', 'rating']);
        $userRating = null;

        foreach ($ratings as $rating) {
            $index = 5 - (int) $rating->rating;
            if ($index >= 0 && $index <= 4) {
                $distribution[$index]++;
            }
            if ($visitor !== null && $rating->visitor_token === $visitor) {
                $userRating = (int) $rating->rating;
            }
        }

        $count = array_sum($distribution);
        $total = 0;
        foreach ($distribution as $index => $bucket) {
            $total += $bucket * (5 - $index);
        }

        return [
            'average' => $count > 0 ? round($total / $count, 1) : 0.0,
            'count' => $count,
            'distribution' => $distribution,
            'userRating' => $userRating,
        ];
    }

    /**
     * Approved comments: visitor comments newest first, then seeded comments oldest first.
     *
     * @return Collection<int, BlogComment>
     */
    public function approvedComments(): Collection
    {
        $comments = $this->relationLoaded('comments') ? $this->comments : $this->comments()->get();
        $approved = $comments->where('is_approved', true);

        $visitor = $approved
            ->filter(fn (BlogComment $comment) => ! $comment->is_seed)
            ->sortByDesc(fn (BlogComment $comment) => sprintf('%020d-%010d', $comment->created_at?->timestamp ?? 0, $comment->id));

        $seeded = $approved
            ->filter(fn (BlogComment $comment) => (bool) $comment->is_seed)
            ->sortBy(fn (BlogComment $comment) => sprintf('%020d-%010d', $comment->created_at?->timestamp ?? 0, $comment->id));

        return $visitor->concat($seeded)->values();
    }

    /**
     * Exact shape consumed by the public frontend (BlogPost type).
     *
     * @return array<string, mixed>
     */
    public function toSiteArray(?string $visitor = null): array
    {
        $category = $this->relationLoaded('category') ? $this->category : $this->category()->first();

        return [
            'id' => $this->id,
            'slug' => (string) $this->slug,
            'title' => (string) $this->title,
            'excerpt' => (string) ($this->excerpt ?? ''),
            'category' => (string) ($category?->value ?? ''),
            'tags' => array_values($this->tags ?? []),
            'cover' => (string) ($this->cover ?? ''),
            'author' => (string) $this->author,
            'date' => $this->published_at?->format('Y-m-d') ?? '',
            'read_time' => (int) $this->read_time,
            'views' => (int) $this->views,
            'rating_distribution' => $this->ratingDistribution(),
            'is_featured' => (bool) $this->is_featured,
            'is_published' => (bool) $this->is_published,
            'position' => (int) $this->position,
            'sections' => array_values($this->sections ?? []),
            'comments' => $this->approvedComments()
                ->map(fn (BlogComment $comment) => $comment->toSiteArray($visitor))
                ->values()
                ->all(),
            'comments_count' => $this->approvedComments()->count(),
        ];
    }

    /**
     * Lightweight card/list payload: no article body and no comment bodies.
     *
     * @return array<string, mixed>
     */
    public function toSummaryArray(): array
    {
        $category = $this->relationLoaded('category') ? $this->category : $this->category()->first();
        $commentsCount = $this->attributes['approved_comments_count'] ?? null;

        if ($commentsCount === null) {
            $commentsCount = $this->relationLoaded('comments')
                ? $this->approvedComments()->count()
                : $this->comments()->where('is_approved', true)->count();
        }

        return [
            'id' => $this->id,
            'slug' => (string) $this->slug,
            'title' => (string) $this->title,
            'excerpt' => (string) ($this->excerpt ?? ''),
            'category' => (string) ($category?->value ?? ''),
            'tags' => array_values($this->tags ?? []),
            'cover' => (string) ($this->cover ?? ''),
            'author' => (string) $this->author,
            'date' => $this->published_at?->format('Y-m-d') ?? '',
            'read_time' => (int) $this->read_time,
            'views' => (int) $this->views,
            'rating_distribution' => $this->ratingDistribution(),
            'is_featured' => (bool) $this->is_featured,
            'is_published' => (bool) $this->is_published,
            'position' => (int) $this->position,
            'comments_count' => (int) $commentsCount,
        ];
    }

    /**
     * Payload used by the admin blog list. Omits the article body; the editor
     * fetches the full form payload for a single post via toAdminFormArray().
     *
     * @return array<string, mixed>
     */
    public function toAdminSummaryArray(): array
    {
        $ratings = $this->relationLoaded('ratings') ? $this->ratings : $this->ratings()->get(['rating']);
        $ratingCount = $ratings->count();

        return [
            'id' => $this->id,
            'slug' => (string) $this->slug,
            'title' => (string) $this->title,
            'excerpt' => (string) ($this->excerpt ?? ''),
            'blog_category_id' => $this->blog_category_id,
            'category' => (string) ($this->category?->value ?? ''),
            'tags' => array_values($this->tags ?? []),
            'cover' => (string) ($this->cover ?? ''),
            'author' => (string) $this->author,
            'published_at' => $this->published_at?->format('Y-m-d') ?? '',
            'read_time' => (int) $this->read_time,
            'views' => (int) $this->views,
            'rating_distribution' => $this->baseDistribution(),
            'blocks_count' => count($this->sections ?? []),
            'is_featured' => (bool) $this->is_featured,
            'is_published' => (bool) $this->is_published,
            'position' => (int) $this->position,
            'comments_count' => $this->comments_count ?? $this->comments()->count(),
            'rating_average' => $ratingCount > 0 ? round($ratings->avg('rating'), 1) : null,
            'rating_count' => $ratingCount,
        ];
    }

    /**
     * Full payload used by the admin blog editor.
     *
     * @return array<string, mixed>
     */
    public function toAdminFormArray(): array
    {
        $ratings = $this->relationLoaded('ratings') ? $this->ratings : $this->ratings()->get(['rating']);
        $ratingCount = $ratings->count();

        return [
            'id' => $this->id,
            'slug' => (string) $this->slug,
            'title' => (string) $this->title,
            'excerpt' => (string) ($this->excerpt ?? ''),
            'blog_category_id' => $this->blog_category_id,
            'category' => $this->relationLoaded('category') ? (string) ($this->category?->value ?? '') : '',
            'tags' => array_values($this->tags ?? []),
            'cover' => (string) ($this->cover ?? ''),
            'author' => (string) $this->author,
            'published_at' => $this->published_at?->format('Y-m-d') ?? '',
            'read_time' => (int) $this->read_time,
            'views' => (int) $this->views,
            'rating_distribution' => $this->baseDistribution(),
            'sections' => array_values($this->sections ?? []),
            'is_featured' => (bool) $this->is_featured,
            'is_published' => (bool) $this->is_published,
            'position' => (int) $this->position,
            'comments_count' => $this->relationLoaded('comments') ? $this->comments->count() : $this->comments()->count(),
            'rating_average' => $ratingCount > 0 ? round($ratings->avg('rating'), 1) : null,
            'rating_count' => $ratingCount,
        ];
    }
}
