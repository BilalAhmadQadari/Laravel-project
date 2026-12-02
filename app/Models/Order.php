<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    // An order belongs to one product
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // An order belongs to one user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
