<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'discount_id',
        'discount_amount',
        'total_amount',
        'payment_status',
        'shipment_status',
        'shipping_name',
        'shipping_email',
        'shipping_phone',
        'shipping_address',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (! $order->order_number) {
                $order->order_number = 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function shipping()
    {
        return $this->hasOne(Shipping::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }

    public function refreshShipmentStatus(): void
    {
        $statuses = $this->items()->pluck('fulfillment_status');

        if ($statuses->every(fn ($status) => $status === 'delivered')) {
            $this->update(['shipment_status' => 'delivered']);

            return;
        }

        if ($statuses->every(fn ($status) => in_array($status, ['shipped', 'delivered'], true))) {
            $this->update(['shipment_status' => 'shipped']);

            return;
        }

        if ($statuses->contains(fn ($status) => in_array($status, ['processing', 'shipped', 'delivered'], true))) {
            $this->update(['shipment_status' => 'processing']);

            return;
        }

        $this->update(['shipment_status' => 'pending']);
    }
}
