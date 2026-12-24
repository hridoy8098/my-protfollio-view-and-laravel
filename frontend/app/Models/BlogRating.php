<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogRating extends Model
{
    protected $fillable = ['blog_post_id', 'visitor_token', 'rating'];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }
}
