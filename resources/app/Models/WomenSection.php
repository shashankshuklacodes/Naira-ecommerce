<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WomenSection extends Model
{
    protected $guarded = [];

    public static function getData()
    {
        $record = static::first();
        if (!$record) {
            return new static([
                'banner_title' => 'Explore Women’s Collection',
                'banner_subtitle' => 'Bold. Beautiful. Comfortable.',
                'banner_button_text' => 'Shop Now',
                'banner_button_url' => '#',
                'section_title' => 'Comfort Couture Collection',
                'active_tab' => 'Women',
            ]);
        }
        return $record;
    }
}
