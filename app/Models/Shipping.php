<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    protected $fillable = [
        'order_id',
        'shipping_method',
        'shipping_status',
        'shipping_cost',
        'tracking_number',
        'carrier',
        'shipped_at',
        'delivered_at',
    ];

    protected function casts()
    {
        return [
           'shipping_cost' => 'decimal:2',
           'shipped_at' => 'datetime',
           'delivered_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
