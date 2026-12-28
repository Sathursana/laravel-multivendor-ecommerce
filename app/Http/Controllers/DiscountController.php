<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DiscountController extends Controller
{
    public function apply(Request $request)
    {
        $data = $request->validate([
            'discount_code' => [
                'required',
                'string',
                'max:50',
            ],
        ]);

        // Get Current User Cart
        $cart = Cart::with('items.product')
            ->where('user_id', auth()->id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return back()->with(
                'error',
                'Your cart is empty.'
            );
        }

        //  Calculate Current Cart Subtotal
        $subtotal = $cart->items->sum(function ($item) {

            return
                (float) $item->product->price
                * $item->quantity;
        });

        // Normalize Coupon Code
        $code = Str::upper(
            trim($data['discount_code'])
        );

        
        // Find Active Discount
        $discount = Discount::where('code', $code)
            ->where('is_active', true)
            ->first();

        if (!$discount) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Invalid discount code.'
                );
        }

        //  Check Start Date
        if (
            $discount->starts_at &&
            now()->lt($discount->starts_at)
        ) {
            return back()->with(
                'error',
                'This discount is not active yet.'
            );
        }

        // Check Expiry Date
        if (
            $discount->expires_at &&
            now()->gt($discount->expires_at)
        ) {
            return back()->with(
                'error',
                'This discount has expired.'
            );
        }

        // Minimum Order Amount
        if (
            $discount->minimum_order_amount !== null &&
            $subtotal < (float) $discount->minimum_order_amount
        ) {
            return back()->with(
                'error',
                'Minimum order amount is Rs. ' .
                number_format(
                    (float) $discount->minimum_order_amount,
                    2
                )
            );
        }


        // Calculate Discount Amount
        if ($discount->discount_type === 'percentage') {
            $discountAmount =
                $subtotal
                * ((float) $discount->discount_value / 100);

        } else {
            $discountAmount =
                (float) $discount->discount_value;
        }

        // Maximum Discount Limit
        if (
            $discount->maximum_discount !== null &&
            $discountAmount > (float) $discount->maximum_discount
        ) {
            $discountAmount =
                (float) $discount->maximum_discount;
        }

        // Discount Cannot Exceed Cart Subtotal
        $discountAmount = min(
            $discountAmount,
            $subtotal
        );
        // Store Applied Discount In Session
        session([
            'discount' => [
                'id' => $discount->id,
                'code' => $discount->code,
                'amount' => round($discountAmount, 2),
            ],
        ]);

        return back()->with(
            'success',
            $discount->code .
            ' applied successfully.'
        );
    }


    public function remove()
    {
        session()->forget('discount');

        return back()->with(
            'success',
            'Discount removed successfully.'
        );
    }

}
