<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Skill extends Model
{
    protected $fillable = ['skill_category_id', 'name', 'icon', 'position', 'is_published'];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(SkillCategory::class, 'skill_category_id');
    }

    public function toSiteArray(): array
    {
        return [
            'id' => $this->id,
            'category_id' => (int) $this->skill_category_id,
            'name' => (string) $this->name,
            'icon' => (string) $this->icon,
            'position' => (int) $this->position,
            'is_published' => (bool) $this->is_published,
        ];
    }
}
