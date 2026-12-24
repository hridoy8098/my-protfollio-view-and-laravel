<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioCategory extends Model
{
    protected $fillable = ['value', 'label', 'position', 'is_published'];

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
            'value' => (string) $this->value,
            'label' => (string) $this->label,
            'position' => (int) $this->position,
            'is_published' => (bool) $this->is_published,
        ];
    }
}
