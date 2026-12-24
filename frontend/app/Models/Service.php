<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['icon', 'title', 'description', 'points', 'position', 'is_published'];

    protected function casts(): array
    {
        return [
            'points' => 'array',
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function toSiteArray(): array
    {
        return [
            'id' => $this->id,
            'icon' => (string) $this->icon,
            'title' => (string) $this->title,
            'description' => (string) $this->description,
            'points' => array_values($this->points ?? []),
            'position' => (int) $this->position,
            'is_published' => (bool) $this->is_published,
        ];
    }
}
