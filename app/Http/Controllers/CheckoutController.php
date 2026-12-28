<?php

namespace App\Http\Controllers;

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
    public function index()
    {
        if (! auth()->user()->canShop()) {
            return redirect(auth()->user()->homeUrl())->with(
                'error',
                'Vendors cannot place orders. Only customers can buy products.'
            );
        }

        $cart = $this->cart();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        foreach ($cart->items as $item) {
            if ($item->product->user_id === auth()->id()) {
                return redirect()
                    ->route('cart.index')
                    ->with('error', 'Remove your own products before checkout.');
            }

            if ($item->quantity > $item->product->stock_quantity) {
                return redirect()
                    ->route('cart.index')
                    ->with('error', $item->product->name.' does not have enough stock.');
            }
        }

        $subtotal = CartTotals::subtotal($cart);
        $discountAmount = CartTotals::discountAmount($subtotal);
        $shippingRates = ShippingRate::activeRates();

        return view('checkout.index', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'discountAmount' => $discountAmount,
            'shippingRates' => $shippingRates,
            'user' => auth()->user(),
        ]);
    }

    public function store(Request $request)
    {
        if (! auth()->user()->canShop()) {

            return redirect(auth()->user()->homeUrl())->with(
                'error',
                'Vendors cannot place orders. Only customers can buy products.'
            );
        }

        $shippingMethods =
            ShippingRate::activeRates()
                ->pluck('method');

        if ($shippingMethods->isEmpty()) {

            $shippingMethods =
                collect([
                    'standard',
                    'express',
                ]);
        }

        $data = $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:30',
            'shipping_address' => 'required|string|max:1000',
            'shipping_method' => 'required|string',
            'payment_method' => 'required|in:cash_on_delivery,bank_transfer,payhere',

        ]);

        if (
            ! $shippingMethods
                ->contains($data['shipping_method'])
        ) {

            throw ValidationException::withMessages([
                'shipping_method' => 'The selected shipping method is invalid.',

            ]);
        }

        $cart = $this->cart();

        if (
            ! $cart ||
            $cart->items->isEmpty()
        ) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Your cart is empty.'
                );
        }

        $order = DB::transaction(
            function () use (
                $cart,
                $data
            ) {

                $cart->load(
                    'items.product'
                );

                foreach (
                    $cart->items as $item
                ) {

                    $product =
                        Product::where(
                            'id',
                            $item->product_id
                        )
                            ->lockForUpdate()
                            ->first();

                    if (! $product) {

                        throw ValidationException::withMessages([
                            'cart' => 'A product in your cart is no longer available.',

                        ]);
                    }

                    if (
                        $product->user_id ===
                        auth()->id()
                    ) {

                        throw ValidationException::withMessages([
                            'cart' => 'You cannot purchase your own product.',

                        ]);
                    }

                    if (
                        $item->quantity >
                        $product->stock_quantity
                    ) {

                        throw ValidationException::withMessages([
                            'cart' => $product->name.
                                ' only has '.
                                $product->stock_quantity.
                                ' in stock.',

                        ]);
                    }
                }

                $subtotal =
                    CartTotals::subtotal(
                        $cart
                    );

                $discountAmount =
                    CartTotals::discountAmount(
                        $subtotal
                    );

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

                $order =
                    Order::create([
                        'user_id' => auth()->id(),
                        'discount_id' => session('discount.id'),
                        'discount_amount' => $discountAmount,
                        'total_amount' => $total,
                        'payment_status' => 'pending',
                        'shipment_status' => 'pending',
                        'shipping_name' => $data['shipping_name'],
                        'shipping_email' => $data['shipping_email'],
                        'shipping_phone' => $data['shipping_phone'],
                        'shipping_address' => $data['shipping_address'],
                    ]);

                foreach (
                    $cart->items as $item
                ) {

                    $product =
                        Product::where(
                            'id',
                            $item->product_id
                        )
                            ->lockForUpdate()
                            ->first();

                    $order->items()->create([
                        'product_id' => $product->id,
                        'vendor_id' => $product->user_id,
                        'quantity' => $item->quantity,
                        'price' => $product->price,
                        'fulfillment_status' => 'pending',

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
                    'currency' => 'LKR',

                ]);

                $order->shipping()->create([
                    'shipping_method' => $data['shipping_method'],
                    'shipping_status' => 'pending',
                    'shipping_cost' => $shippingCost,

                ]);

                if (
                    $data['payment_method'] !==
                    'payhere'
                ) {

                    $cart
                        ->items()
                        ->delete();

                    session()->forget(
                        'discount'
                    );
                }

                return $order;

            }
        );

        if (
            $data['payment_method'] ===
            'payhere'
        ) {

            return redirect()
                ->route(
                    'payhere.checkout',
                    $order
                );
        }

        return redirect()
            ->route(
                'orders.show',
                $order
            )
            ->with(
                'success',
                'Order '.
                $order->order_number.
                'placed successfully.'
            );
    }

    protected function cart(): ?Cart
    {
        return Cart::with(['items.product.category', 'items.product.user'])
            ->where('user_id', auth()->id())
            ->first();
    }
}
