<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'product_id',
        'product_name',
        'product_sku',
        'product_price',
        'size',
        'quantity',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'pincode',
        'thumbnail',
        'status'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
