<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;


class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = Wishlist::with([
            'items.product.category',
            'items.product.attributes'
        ])->where('user_id', auth()->id())->first();

        return view('wishlist.index', compact('wishlist'));
    }

    public function store(Product $product)
    {
        $wishlist = Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
        ]);

        $existingItem = $wishlist->items()
        ->where('product_id', $product->id)->first();

        if($existingItem) {
            return back()->with(
                'info',
                $product->name . 'is already in your wishlist'
                );
        }

        $wishlist->items()->create([
            'product_id' => $product->id
        ]);

        return back()->with('success', $product->name . ' added to wishlist.');

    }

    public function destroy(WishlistItem $wishlistItem)
    {
        if (
            $wishlistItem->wishlist->user_id
            !== auth()->id()
        ) {
            abort(403, 'Unauthorized action.');
        }

        $productName =
            $wishlistItem->product?->name ?? 'Product';

        $wishlistItem->delete();

        return back()->with(
            'success',
            $productName . ' removed from your wishlist.'
        );
    }

    public function clear()
    {
         $wishlist = Wishlist::where(
            'user_id',
            auth()->id()
        )->first();

        if (!$wishlist) {

            return back()->with(
                'info',
                'Your wishlist is already empty.'
            );
        }

        $wishlist->items()->delete();

        return back()->with(
            'success',
            'Wishlist cleared successfully.'
        );
    }
}
