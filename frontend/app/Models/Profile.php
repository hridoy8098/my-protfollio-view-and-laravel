<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'role',
        'typed_items',
        'subtitle',
        'cv_url',
        'email',
        'phone',
        'city',
        'degree',
        'availability',
        'github_handle',
        'github_url',
        'linkedin_handle',
        'linkedin_url',
        'photo_url',
        'avatar_url',
        'hero_bg_url',
        'about_headline',
        'about_intro',
        'about_body',
        'resume_summary',
        'resume_bullets',
        'facts',
    ];

    protected function casts(): array
    {
        return [
            'typed_items' => 'array',
            'about_body' => 'array',
            'resume_bullets' => 'array',
            'facts' => 'array',
        ];
    }

    public static function current(): self
    {
        $profile = static::query()->first();

        if ($profile) {
            return $profile;
        }

        return static::query()->create([
            'name' => 'Hridoy Hussain',
            'role' => 'Full-Stack Developer & AI/ML Engineer',
            'typed_items' => ['Full-Stack Developer', 'AI/ML Engineer'],
            'subtitle' => '',
            'email' => '',
            'about_body' => [],
            'resume_bullets' => [],
            'facts' => [],
        ]);
    }

    /**
     * Exact shape consumed by the public frontend (Profile type).
     *
     * @return array<string, mixed>
     */
    public function toSiteArray(): array
    {
        return [
            'name' => (string) $this->name,
            'role' => (string) $this->role,
            'typed_items' => array_values($this->typed_items ?? []),
            'subtitle' => (string) ($this->subtitle ?? ''),
            'cv_url' => (string) ($this->cv_url ?? ''),
            'email' => (string) ($this->email ?? ''),
            'phone' => (string) ($this->phone ?? ''),
            'city' => (string) ($this->city ?? ''),
            'degree' => (string) ($this->degree ?? ''),
            'availability' => (string) ($this->availability ?? ''),
            'github_handle' => (string) ($this->github_handle ?? ''),
            'github_url' => (string) ($this->github_url ?? ''),
            'linkedin_handle' => (string) ($this->linkedin_handle ?? ''),
            'linkedin_url' => (string) ($this->linkedin_url ?? ''),
            'photo_url' => (string) ($this->photo_url ?? ''),
            'avatar_url' => (string) ($this->avatar_url ?? ''),
            'hero_bg_url' => (string) ($this->hero_bg_url ?? ''),
            'about_headline' => (string) ($this->about_headline ?? ''),
            'about_intro' => (string) ($this->about_intro ?? ''),
            'about_body' => array_values($this->about_body ?? []),
            'resume_summary' => (string) ($this->resume_summary ?? ''),
            'resume_bullets' => array_values($this->resume_bullets ?? []),
            'facts' => array_values(array_map(
                fn ($fact) => [
                    'label' => (string) ($fact['label'] ?? ''),
                    'value' => (string) ($fact['value'] ?? ''),
                ],
                is_array($this->facts) ? $this->facts : [],
            )),
        ];
    }
}
