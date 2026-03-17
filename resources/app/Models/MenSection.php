<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenSection extends Model
{
    protected $guarded = [];

    public static function getData()
    {
        $record = static::first();
        if (!$record) {
            return new static([
                'banner_title' => 'Explore Men’s Collection',
                'banner_subtitle' => 'Fresh looks, modern vibes',
                'banner_button_text' => 'Shop Now',
                'banner_button_url' => '#',
                'section_title' => 'Cool Coded Collection',
                'active_tab' => 'Men',
            ]);
        }
        return $record;
    }
}
