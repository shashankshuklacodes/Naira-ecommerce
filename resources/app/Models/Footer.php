<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    protected $guarded = [];

    protected $casts = [
        'about_links' => 'array',
        'account_links' => 'array',
        'policy_links' => 'array',
        'support_links' => 'array',
    ];

    public static function getData()
    {
        $footer = static::first();
        if (!$footer) {
            return new static([
                'address' => 'BME 2/937A, HEMANT VIHAR SECTOR 4, KANPUR, UP - 208027, INDIA',
                'email' => 'cavineetdwivedi@gmail.com',
                'phone' => '+91-81-7884-8884',
                'address_icon' => 'bi-geo-alt-fill',
                'email_icon' => 'bi-envelope-fill',
                'phone_icon' => 'bi-telephone-fill',
                'about_title' => 'ABOUT',
                'account_title' => 'ACCOUNT',
                'policy_title' => 'POLICY',
                'support_title' => 'SUPPORT',
                'facebook_url' => '#',
                'instagram_url' => '#',
                'twitter_url' => '#',
                'linkedin_url' => '#',
                'facebook_icon' => 'bi-facebook',
                'instagram_icon' => 'bi-instagram',
                'twitter_icon' => 'bi-twitter-x',
                'linkedin_icon' => 'bi-linkedin',
                'copyright' => '© 2025 Zen-X. All rights reserved.',
                'about_links' => [
                    ['text' => 'Investor Relations', 'url' => '#'],
                    ['text' => 'Careers', 'url' => '#'],
                    ['text' => 'Sitemap', 'url' => '#'],
                    ['text' => 'Blog', 'url' => '#'],
                ],
                'account_links' => [
                    ['text' => 'Track Order', 'url' => '#'],
                    ['text' => 'Terms of Use', 'url' => '#'],
                ],
                'policy_links' => [
                    ['text' => 'Privacy Policy', 'url' => '#'],
                    ['text' => 'Gift Card Policy', 'url' => '#'],
                    ['text' => 'Return Policy', 'url' => '#'],
                ],
                'support_links' => [
                    ['text' => 'FAQs', 'url' => '#'],
                    ['text' => 'Contact Us', 'url' => '#'],
                    ['text' => 'Grievance', 'url' => '#'],
                ],
            ]);
        }
        return $footer;
    }
}
