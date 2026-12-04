<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LibraryBook extends Model
{
    protected $fillable = [
        'category_id',
        'code',
        'title',
        'author',
        'publisher',
        'publication_year',
        'synopsis',
        'cover_image',
        'availability_status',
        'is_recommended',
        'is_demo',
    ];

    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'is_recommended' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(LibraryCategory::class, 'category_id');
    }
}
