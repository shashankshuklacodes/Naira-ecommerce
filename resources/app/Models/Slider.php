<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $guarded = [];

    protected $casts = [
        'slides' => 'array',
    ];

    public static function getSlides()
    {
        return static::first()?->slides ?? [];
    }
}
