<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'status'];

    protected $casts = [
        'status' => 'string',
    ];

    // Scope for active categories
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }


    public function subcategories()
    {
        return $this->hasMany(Subcategory::class);
    }
}
