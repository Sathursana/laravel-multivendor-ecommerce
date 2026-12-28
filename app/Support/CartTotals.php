<?php

namespace App\Support;

use App\Models\Cart;
use App\Models\Discount;
use App\Models\ShippingRate;

class CartTotals
{
    public static function subtotal(?Cart $cart): float
    {
        if (! $cart) {
            return 0;
        }

        return (float) $cart->items->sum(function ($item) {
            return (float) $item->product->price * $item->quantity;
        });
    }

    public static function discountAmount(float $subtotal): float
    {
        $discountId = session('discount.id');

        if (! $discountId) {
            return 0;
        }

        $discount = Discount::find($discountId);

        if (! $discount || ! $discount->is_active) {
            session()->forget('discount');

            return 0;
        }

        if ($discount->starts_at && now()->lt($discount->starts_at)) {
            session()->forget('discount');

            return 0;
        }

        if ($discount->expires_at && now()->gt($discount->expires_at)) {
            session()->forget('discount');

            return 0;
        }

        if ($discount->minimum_order_amount !== null && $subtotal < (float) $discount->minimum_order_amount) {
            session()->forget('discount');

            return 0;
        }

        $discountAmount = $discount->discount_type === 'percentage'
            ? $subtotal * ((float) $discount->discount_value / 100)
            : (float) $discount->discount_value;

        if ($discount->maximum_discount !== null && $discountAmount > (float) $discount->maximum_discount) {
            $discountAmount = (float) $discount->maximum_discount;
        }

        $discountAmount = min($discountAmount, $subtotal);
        $discountAmount = round($discountAmount, 2);

        session(['discount.amount' => $discountAmount]);

        return $discountAmount;
    }

    public static function shippingCost(string $method, float $subtotal): float
    {
        return ShippingRate::costFor($method, $subtotal);
    }

    public static function total(float $subtotal, float $discountAmount, float $shippingCost): float
    {
        return max(0, round($subtotal - $discountAmount + $shippingCost, 2));
    }
}
