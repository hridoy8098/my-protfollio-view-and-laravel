<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'education';

    protected $fillable = ['degree', 'institution', 'description', 'position', 'is_published'];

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
            'degree' => (string) $this->degree,
            'institution' => (string) $this->institution,
            'description' => (string) ($this->description ?? ''),
            'position' => (int) $this->position,
            'is_published' => (bool) $this->is_published,
        ];
    }
}
