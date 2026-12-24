<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavItem extends Model
{
    protected $fillable = ['section_id', 'label', 'icon', 'position', 'is_published'];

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
            'section_id' => (string) $this->section_id,
            'label' => (string) $this->label,
            'icon' => (string) $this->icon,
            'position' => (int) $this->position,
            'is_published' => (bool) $this->is_published,
        ];
    }
}
