<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryNews extends Model
{
    protected $table = 'library_news';

    protected $fillable = [
        'title',
        'category',
        'published_date',
        'image',
        'content',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'published_date' => 'date',
            'is_demo' => 'boolean',
        ];
    }
}
