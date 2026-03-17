<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Innercategory extends Model
{
    protected $fillable = ['subcategory_id', 'name', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }
}
