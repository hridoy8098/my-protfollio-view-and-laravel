<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogComment extends Model
{
    protected $fillable = ['blog_post_id', 'name', 'text', 'rating', 'visitor_token', 'is_seed', 'is_approved'];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_seed' => 'boolean',
            'is_approved' => 'boolean',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(BlogPost::class, 'blog_post_id');
    }

    /**
     * @return array<string, mixed>
     */
    public function toSiteArray(?string $visitor = null): array
    {
        $isMine = ! $this->is_seed
            && $visitor !== null
            && is_string($this->visitor_token)
            && $this->visitor_token !== ''
            && hash_equals($this->visitor_token, $visitor);

        return [
            'id' => (string) $this->id,
            'name' => (string) $this->name,
            'text' => (string) $this->text,
            'rating' => $this->rating !== null ? (int) $this->rating : null,
            'date' => ($this->created_at ?? now())->toIso8601String(),
            'is_seed' => (bool) $this->is_seed,
            'is_mine' => $isMine,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toAdminArray(): array
    {
        return [
            'id' => $this->id,
            'blog_post_id' => $this->blog_post_id,
            'post_title' => $this->relationLoaded('post') ? (string) $this->post?->title : '',
            'post_slug' => $this->relationLoaded('post') ? (string) $this->post?->slug : '',
            'name' => (string) $this->name,
            'text' => (string) $this->text,
            'rating' => $this->rating !== null ? (int) $this->rating : null,
            'is_seed' => (bool) $this->is_seed,
            'is_approved' => (bool) $this->is_approved,
            'created_at' => $this->created_at?->toIso8601String() ?? '',
            'date_label' => $this->created_at?->format('M j, Y · g:i A') ?? '',
        ];
    }
}
