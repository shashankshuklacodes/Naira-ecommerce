<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'description',
        'long_description',
        'price',
        'material',
        'features',
        'colors',
        'sizes',
        'thumbnail',
        'images',
        'category_id',
        'subcategory_id',
        'innercategory_id',
        'brand',
        'stock',
        'status',
        'discount',
        'gender',
        'slug',
    ];

    protected $casts = [
        'features' => 'array',
        'colors' => 'array',
        'sizes' => 'array',
        'images' => 'array',
    ];

    // Relationships (ADDED)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function innercategory()
    {
        return $this->belongsTo(Innercategory::class);
    }
    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function order()
    {
        return $this->hasMany(CartItem::class);
    }

    public function isWishlisted()
    {
        if (!auth()->check()) return false;
        return $this->wishlist()->where('user_id', auth()->id())->exists();
    }
    public function isOrdered()
    {
        if (!auth()->check()) return false;
        return $this->order()->where('user_id', auth()->id())->exists();
    }
}
