<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class ShippingRate extends Model
{
    protected $fillable = [
        'method',
        'name',
        'cost',
        'free_over_amount',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'cost' => 'decimal:2',
            'free_over_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function costForSubtotal(float $subtotal): float
    {
        if ($this->free_over_amount !== null && $subtotal >= (float) $this->free_over_amount) {
            return 0;
        }

        return (float) $this->cost;
    }

    public static function freeShippingFrom(): ?float
    {
        $rate = static::activeRates()->first(function ($rate) {
            return $rate->free_over_amount !== null;
        });

        return $rate?->free_over_amount !== null ? (float) $rate->free_over_amount : null;
    }

    public function labelForSubtotal(float $subtotal): string
    {
        $amount = $this->costForSubtotal($subtotal);

        if ($amount <= 0) {
            if ($this->free_over_amount !== null) {
                return 'Free over Rs. '.number_format((float) $this->free_over_amount, 2);
            }

            return 'Free';
        }

        $label = 'Rs. '.number_format($amount, 2);

        if ($this->free_over_amount !== null) {
            $label .= ' · Free over Rs. '.number_format((float) $this->free_over_amount, 2);
        }

        return $label;
    }

    public static function costFor(string $method, float $subtotal): float
    {
        if (Schema::hasTable('shipping_rates')) {
            $rate = static::query()
                ->where('method', $method)
                ->where('is_active', true)
                ->first();

            if ($rate) {
                return $rate->costForSubtotal($subtotal);
            }
        }

        if ($method === 'express') {
            return 500;
        }

        return $subtotal >= 5000 ? 0 : 250;
    }

    public static function activeRates()
    {
        if (! Schema::hasTable('shipping_rates')) {
            return collect();
        }

        return static::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }
}
