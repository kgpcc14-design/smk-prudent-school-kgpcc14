<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryVisit extends Model
{
    protected $fillable = [
        'visitor_name',
        'visitor_class_or_role',
        'purpose',
        'notes',
        'visited_at',
    ];

    protected function casts(): array
    {
        return [
            'visited_at' => 'datetime',
        ];
    }
}
