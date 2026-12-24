<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = ['label', 'icon', 'url', 'position', 'is_published'];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function toSiteArray(): array
    {
        return [
            'id' => $this->id,
            'label' => (string) $this->label,
            'icon' => (string) $this->icon,
            'url' => (string) $this->url,
            'position' => (int) $this->position,
            'is_published' => (bool) $this->is_published,
        ];
    }
}
