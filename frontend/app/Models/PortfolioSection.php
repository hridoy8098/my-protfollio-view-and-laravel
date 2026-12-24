<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioSection extends Model
{
    protected $fillable = ['portfolio_item_id', 'section_key', 'title', 'icon', 'items', 'position'];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'position' => 'integer',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(PortfolioItem::class, 'portfolio_item_id');
    }

    public function toSiteArray(): array
    {
        return [
            'id' => (string) $this->section_key,
            'title' => (string) $this->title,
            'icon' => (string) $this->icon,
            'items' => array_values($this->items ?? []),
        ];
    }
}
