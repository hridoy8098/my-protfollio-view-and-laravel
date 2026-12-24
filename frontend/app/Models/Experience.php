<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $table = 'experience';

    protected $fillable = ['role', 'organization', 'period', 'responsibilities', 'description', 'position', 'is_published'];

    protected function casts(): array
    {
        return [
            'responsibilities' => 'array',
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function toSiteArray(): array
    {
        return [
            'id' => $this->id,
            'role' => (string) $this->role,
            'organization' => (string) $this->organization,
            'period' => (string) ($this->period ?? ''),
            'responsibilities' => array_values($this->responsibilities ?? []),
            'description' => (string) ($this->description ?? ''),
            'position' => (int) $this->position,
            'is_published' => (bool) $this->is_published,
        ];
    }
}
