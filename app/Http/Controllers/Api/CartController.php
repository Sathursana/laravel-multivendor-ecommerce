<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::with(['items.product.category','items.product.user',])
        ->where('user_id', $request->user()->id)
        ->first();

        if (! $cart) {
            return response()->json([
                'success' => true,
                'message' => 'Cart is empty.',
                'data' => [
                    'items' => [],
                    'product_count' => 0,
                    'total_quantity' => 0,
                    'subtotal' => 0,
                ],
            ]);
        }

        $subtotal = $cart->items->sum(function ($item) {
            return (float) $item->product->price * $item->quantity;
        });

        return response()->json([
            'success' => true,
            'message' => 'Cart retrieved successfully.',
            'data' => [
                'id' => $cart->id,
                'items' => $cart->items,
                'product_count' => $cart->items->count(),
                'total_quantity' => $cart->items->sum('quantity'),
                'subtotal' => round($subtotal, 2),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = $request->user();

        if (! $user->canShop()) {
            return response()->json([
                'success' => false,
                'message' => 'Vendors cannot add products to cart.',
            ], 403);
        }

        $product = Product::findOrFail($data['product_id']);

        if ($product->user_id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot add your own product to cart.',
            ], 422);
        }

        if ($product->stock_quantity <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'This product is out of stock.',
            ], 422);
        }

        $cart = Cart::firstOrCreate([
            'user_id' => $user->id,
        ]);

        $cartItem = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {

            $newQuantity =
                $cartItem->quantity + $data['quantity'];

            if ($newQuantity > $product->stock_quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only '.$product->stock_quantity.' items are available.',
                ], 422);
            }

            $cartItem->update([
                'quantity' => $newQuantity,
            ]);

        } else {

            if ($data['quantity'] > $product->stock_quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only '.$product->stock_quantity.' items are available.',
                ], 422);
            }

            $cartItem = $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
            ]);
        }

        $cartItem->load('product');

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully.',
            'data' => $cartItem,
        ], 201);
    }

    public function update(Request $request,CartItem $item)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $item->load([
            'cart',
            'product',
        ]);

        if (
            $item->cart->user_id !==
            $request->user()->id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        if (
            $data['quantity'] >
            $item->product->stock_quantity
        ) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Only '.
                    $item->product->stock_quantity.
                    ' items are available.',
            ], 422);
        }

        $item->update([
            'quantity' => $data['quantity'],
        ]);

        $item->load('product');

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully.',
            'data' => $item,
        ]);
    }

    public function destroy(
    Request $request,
    CartItem $item
    ) {
        $item->load('cart');

        if (
            $item->cart->user_id !==
            $request->user()->id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product removed from cart successfully.',
        ]);
    }

    public function clear(Request $request)
    {
        $cart = Cart::where(
            'user_id',
            $request->user()->id
        )->first();

        if ($cart) {
            $cart->items()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully.',
        ]);
    }
}
