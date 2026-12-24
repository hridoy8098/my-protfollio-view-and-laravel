<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkillCategory extends Model
{
    protected $fillable = ['label', 'icon', 'position', 'is_published'];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class)->orderBy('position')->orderBy('id');
    }

    public function toSiteArray(): array
    {
        $skills = $this->relationLoaded('skills')
            ? $this->skills
            : $this->skills()->get();

        return [
            'id' => $this->id,
            'label' => (string) $this->label,
            'icon' => (string) $this->icon,
            'position' => (int) $this->position,
            'is_published' => (bool) $this->is_published,
            'skills' => $skills->map(fn (Skill $skill) => $skill->toSiteArray())->values()->all(),
        ];
    }
}
