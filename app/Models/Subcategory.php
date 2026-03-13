<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    protected $fillable = ['category_id', 'name', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Relationship with Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function innercategories()
    {
        return $this->hasMany(Innercategory::class);
    }
}
