<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_no',
        'cart_token',
        'customer_name',
        'phone',
        'address',
        'total_amount',
        'items',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'integer',
            'items' => 'array',
        ];
    }
}
