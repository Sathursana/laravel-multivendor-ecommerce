<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Discount;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
     public function index()
    {
        $cart = $this->getUserCart();
        $subtotal = $this->calculateSubtotal($cart);
        $discountAmount = $this->getValidDiscountAmount($subtotal);
        $total = max(0, $subtotal - $discountAmount);

        return view(
            'cart.index',
            compact(
                'cart',
                'subtotal',
                'discountAmount',
                'total'
            )
        );
    }


    public function store(
        Request $request,
        Product $product
    ) {
        $data = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);


        if (! auth()->user()->canShop()) {
            return redirect(auth()->user()->homeUrl())->with(
                'error',
                'Vendors cannot place orders. Only customers can buy products.'
            );
        }


        if ($product->user_id === auth()->id()) {

            return back()->with(
                'error',
                'You cannot add your own product to the cart.'
            );
        }


        if (
            $data['quantity'] >
            $product->stock_quantity
        ) {
            return back()->with(
                'error',
                'Not enough stock available.'
            );
        }


        $cart = Cart::firstOrCreate([
            'user_id' => auth()->id(),
        ]);


        $cartItem = $cart->items()
            ->where(
                'product_id',
                $product->id
            )
            ->first();


        if ($cartItem) {

            $newQuantity =
                $cartItem->quantity +
                $data['quantity'];


            if (
                $newQuantity >
                $product->stock_quantity
            ) {
                return back()->with(
                    'error',
                    'You cannot add more than available stock.'
                );
            }


            $cartItem->update([
                'quantity' => $newQuantity,
            ]);

        } else {

            $cart->items()->create([
                'product_id' =>
                    $product->id,

                'quantity' =>
                    $data['quantity'],
            ]);
        }

        session()->forget('discount');

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                $product->name .
                ' added to cart.'
            );
    }

    public function update(
        Request $request,
        CartItem $cartItem
    ) {
        $this->ensureCartItemOwner(
            $cartItem
        );

        $data = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);


        if (
            $data['quantity'] >
            $cartItem->product->stock_quantity
        ) {
            return back()->with(
                'error',
                'Only ' .
                $cartItem->product->stock_quantity .
                ' items are available.'
            );
        }

        $cartItem->update([
            'quantity' =>
                $data['quantity'],
        ]);


        session()->forget('discount');

        return back()->with(
            'success',
            'Cart quantity updated.'
        );
    }


    public function destroy(
        CartItem $cartItem
    ) {
        $this->ensureCartItemOwner(
            $cartItem
        );

        $productName =
            $cartItem->product->name;

        $cartItem->delete();

        session()->forget('discount');

        return back()->with(
            'success',
            $productName .
            ' removed from cart.'
        );
    }



    public function clear()
    {
        $cart = Cart::where(
            'user_id',
            auth()->id()
        )->first();

        if ($cart) {
            $cart->items()->delete();
        }

        session()->forget('discount');

        return back()->with(
            'success',
            'Cart cleared successfully.'
        );
    }


    private function getUserCart()
    {
        return Cart::with([
            'items.product.category',
            'items.product.user',
        ])
        ->where(
            'user_id',
            auth()->id()
        )
        ->first();
    }



    private function calculateSubtotal(
        ?Cart $cart
    ): float {

        if (!$cart) {
            return 0;
        }

        return (float) $cart->items
            ->sum(function ($item) {

                return
                    (float) $item->product->price
                    * $item->quantity;
            });
    }


    private function ensureCartItemOwner(
        CartItem $cartItem
    ): void {

        if (
            $cartItem->cart->user_id
            !== auth()->id()
        ) {
            abort(
                403,
                'Unauthorized action.'
            );
        }
    }

    private function getValidDiscountAmount(
        float $subtotal
    ): float {
        $discountId =
            session('discount.id');

        if (!$discountId) {
            return 0;
        }

        $discount = Discount::find(
            $discountId
        );

        if (
            !$discount ||
            !$discount->is_active
        ) {

            session()->forget('discount');
            return 0;
        }


        if (
            $discount->starts_at &&
            now()->lt($discount->starts_at)
        ) {
            session()->forget('discount');
            return 0;
        }


        if (
            $discount->expires_at &&
            now()->gt($discount->expires_at)
        ) {
            session()->forget('discount');
            return 0;
        }


        if (
            $discount->minimum_order_amount !== null &&
            $subtotal <
            (float) $discount->minimum_order_amount
        ) {
            session()->forget('discount');
            return 0;
        }

        if (
            $discount->discount_type
            === 'percentage'
        ) {

            $discountAmount =
                $subtotal
                * (
                    (float) $discount->discount_value
                    / 100
                );

        } else {

            $discountAmount =
                (float) $discount->discount_value;
        }

        if (
            $discount->maximum_discount !== null &&
            $discountAmount >
            (float) $discount->maximum_discount
        ) {

            $discountAmount =
                (float) $discount->maximum_discount;
        }


        $discountAmount =
            min(
                $discountAmount,
                $subtotal
            );

        session([
            'discount.amount' =>
                round($discountAmount, 2),
        ]);


        return round(
            $discountAmount,
            2
        );
    }
}
