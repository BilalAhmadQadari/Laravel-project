<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
     protected $fillable = [
        'user_id',
        'product_id',
        'customer_name',
        'phone',
        'address',
        'price',
        'quantity',
        'status',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
