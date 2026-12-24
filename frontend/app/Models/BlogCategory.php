<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogCategory extends Model
{
    protected $fillable = ['value', 'label', 'icon', 'position', 'is_published'];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class);
    }

    public function toSiteArray(): array
    {
        return [
            'id' => $this->id,
            'value' => (string) $this->value,
            'label' => (string) $this->label,
            'icon' => (string) $this->icon,
            'position' => (int) $this->position,
            'is_published' => (bool) $this->is_published,
        ];
    }
}
