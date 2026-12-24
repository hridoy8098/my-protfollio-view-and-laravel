<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    protected $fillable = [
        'accent',
        'accent_dark',
        'accent_soft',
        'navy',
        'navy_light',
        'heading',
        'body',
        'light',
        'navm',
        'danger',
        'success',
        'hero_overlay_opacity',
        'font_heading',
        'font_body',
        'font_nav',
    ];

    protected function casts(): array
    {
        return [
            'hero_overlay_opacity' => 'integer',
        ];
    }

    public static function defaults(): array
    {
        return [
            'accent' => '#149ddd',
            'accent_dark' => '#0f7fae',
            'accent_soft' => '#d7eefb',
            'navy' => '#040b14',
            'navy_light' => '#151f2b',
            'heading' => '#050d18',
            'body' => '#272829',
            'light' => '#f4fafd',
            'navm' => '#a8a9b4',
            'danger' => '#df1529',
            'success' => '#059652',
            'hero_overlay_opacity' => 30,
            'font_heading' => 'raleway',
            'font_body' => 'roboto',
            'font_nav' => 'poppins',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create(static::defaults());
    }

    /**
     * Exact shape consumed by the public frontend (ThemeSettings type).
     *
     * @return array<string, mixed>
     */
    public function toSiteArray(): array
    {
        return [
            'accent' => (string) $this->accent,
            'accent_dark' => (string) $this->accent_dark,
            'accent_soft' => (string) $this->accent_soft,
            'navy' => (string) $this->navy,
            'navy_light' => (string) $this->navy_light,
            'heading' => (string) $this->heading,
            'body' => (string) $this->body,
            'light' => (string) $this->light,
            'navm' => (string) $this->navm,
            'danger' => (string) $this->danger,
            'success' => (string) $this->success,
            'hero_overlay_opacity' => (int) $this->hero_overlay_opacity,
            'font_heading' => (string) $this->font_heading,
            'font_body' => (string) $this->font_body,
            'font_nav' => (string) $this->font_nav,
            'updated_at' => $this->updated_at?->toIso8601String() ?? '',
        ];
    }
}
