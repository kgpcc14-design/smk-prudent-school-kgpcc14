<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryGallery extends Model
{
    protected $fillable = [
        'title',
        'category',
        'image',
        'caption',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'is_demo' => 'boolean',
        ];
    }
}
