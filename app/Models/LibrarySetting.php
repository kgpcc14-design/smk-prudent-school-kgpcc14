<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibrarySetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Get all settings as an associative array.
     *
     * @return array<string, string>
     */
    public static function allKeyed(): array
    {
        return static::query()->pluck('value', 'key')->map(fn ($v) => (string) $v)->all();
    }
}
