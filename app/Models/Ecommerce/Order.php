<?php

namespace App\Models\Ecommerce;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'order_items',
        'order_status',
        'total_amount'
    ];

    protected $casts = [
        'order_items' => 'array'
    ];

    const STATUSES = ['pending', 'processing', 'completed', 'cancelled'];
}
