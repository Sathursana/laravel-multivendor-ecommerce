<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShippingRate;
use App\Support\CartTotals;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        if (! $user->canShop()) {
            return response()->json([
                'success' => false,
                'message' => 'Only customers can place orders.',
            ], 403);
        }

        $data = $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:1000',
            'shipping_method' => 'required|string',
            'payment_method' =>
                'required|in:cash_on_delivery,bank_transfer,payhere',
        ]);

        $cart = Cart::with('items.product')
            ->where('user_id', $user->id)
            ->first();

        if (! $cart || $cart->items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.',
            ], 422);
        }

        $shippingMethods = ShippingRate::activeRates()
            ->pluck('method');

        if ($shippingMethods->isEmpty()) {
            $shippingMethods = collect([
                'standard',
                'express',
            ]);
        }

        if (! $shippingMethods->contains($data['shipping_method'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid shipping method.',
            ], 422);
        }

        $order = DB::transaction(function () use ($cart, $data, $user) {

            foreach ($cart->items as $item) {

                $product = Product::where('id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'cart' => 'A product in your cart is no longer available.',
                    ]);
                }

                if ($product->user_id === $user->id) {
                    throw ValidationException::withMessages([
                        'cart' => 'You cannot purchase your own product.',
                    ]);
                }

                if ($item->quantity > $product->stock_quantity) {
                    throw ValidationException::withMessages([
                        'cart' =>
                            $product->name .
                            ' only has ' .
                            $product->stock_quantity .
                            ' in stock.',
                    ]);
                }
            }

            $subtotal = CartTotals::subtotal($cart);

            $discountAmount =
                CartTotals::discountAmount($subtotal);

            $shippingCost =
                CartTotals::shippingCost(
                    $data['shipping_method'],
                    $subtotal
                );

            $total =
                CartTotals::total(
                    $subtotal,
                    $discountAmount,
                    $shippingCost
                );

            $order = Order::create([
                'user_id' => $user->id,
                'discount_id' => session('discount.id'),
                'discount_amount' => $discountAmount,
                'total_amount' => $total,
                'payment_status' =>'pending',
                'shipment_status' =>'pending',
                'shipping_name' => $data['shipping_name'],
                'shipping_email' => $data['shipping_email'],
                'shipping_phone' => $data['shipping_phone'],
                'shipping_address' => $data['shipping_address'],
            ]);

            foreach ($cart->items as $item) {

                $product = Product::where(
                    'id',
                    $item->product_id
                )
                    ->lockForUpdate()
                    ->first();

                $order->items()->create([
                    'product_id' => $product->id,
                    'vendor_id' => $product->user_id,
                    'quantity' =>$item->quantity,
                    'price' =>$product->price,
                    'fulfillment_status' =>'pending',
                ]);

                $product->decrement(
                    'stock_quantity',
                    $item->quantity
                );
            }

            $order->payment()->create([
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'amount' => $total,
                'currency' =>'LKR',
            ]);

            $order->shipping()->create([
                'shipping_method' =>$data['shipping_method'],
                'shipping_status' => 'pending',
                'shipping_cost' => $shippingCost,
            ]);

            if ($data['payment_method'] !== 'payhere') {
                $cart->items()->delete();
            }
            return $order;
        });

        $order->load([
            'items.product',
            'payment',
            'shipping',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order created successfully.',
            'data' => $order,
        ], 201);
    }
}
