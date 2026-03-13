<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnTrendPick extends Model
{
    protected $guarded = [];

    protected $casts = [
        'cards' => 'array',
    ];

    // YE METHOD ADD KARO!
    public static function getData()
    {
        return static::first() ?? new static();
    }
}
