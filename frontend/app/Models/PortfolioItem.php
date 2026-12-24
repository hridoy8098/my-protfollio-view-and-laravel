<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PortfolioItem extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'description',
        'image',
        'screenshots',
        'technologies',
        'live_url',
        'github_url',
        'detail_category',
        'detail_client',
        'detail_date',
        'detail_status',
        'is_featured',
        'is_published',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'screenshots' => 'array',
            'technologies' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'position' => 'integer',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(PortfolioCategory::class, 'portfolio_item_category', 'portfolio_item_id', 'portfolio_category_id');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(PortfolioSection::class)->orderBy('position')->orderBy('id');
    }

    /**
     * Exact shape consumed by the public frontend (PortfolioItem type).
     *
     * @return array<string, mixed>
     */
    public function toSiteArray(): array
    {
        $categories = $this->relationLoaded('categories') ? $this->categories : $this->categories()->get();
        $sections = $this->relationLoaded('sections') ? $this->sections : $this->sections()->get();

        return [
            'id' => $this->id,
            'slug' => (string) $this->slug,
            'title' => (string) $this->title,
            'categories' => $categories->pluck('value')->values()->all(),
            'description' => (string) $this->description,
            'image' => (string) ($this->image ?? ''),
            'screenshots' => array_values($this->screenshots ?? []),
            'technologies' => array_values($this->technologies ?? []),
            'live_url' => (string) ($this->live_url ?? ''),
            'github_url' => (string) ($this->github_url ?? ''),
            'detail_category' => (string) ($this->detail_category ?? ''),
            'detail_client' => (string) ($this->detail_client ?? ''),
            'detail_date' => (string) ($this->detail_date ?? ''),
            'detail_status' => (string) ($this->detail_status ?? ''),
            'sections' => $sections->map(fn (PortfolioSection $section) => $section->toSiteArray())->values()->all(),
            'is_featured' => (bool) $this->is_featured,
            'is_published' => (bool) $this->is_published,
            'position' => (int) $this->position,
            'created_at' => $this->created_at?->toIso8601String() ?? '',
        ];
    }
}
