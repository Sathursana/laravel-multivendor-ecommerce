<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Product_Reviews;
use App\Models\ShippingRate;
use App\Models\User;

class FrontendController extends Controller
{
    public function index()
    {
        $categories = Category::parents()
            ->withCount('products')
            ->latest()
            ->take(12)
            ->get();

        if ($categories->isEmpty()) {
            $categories = Category::query()
                ->withCount('products')
                ->latest()
                ->take(12)
                ->get();
        }

        $featuredProducts = Product::with(['category', 'vendor'])
            ->latest()
            ->take(8)
            ->get();

        $vendors = User::vendors()
            ->withCount('products')
            ->orderByDesc('products_count')
            ->latest()
            ->take(8)
            ->get();

        $customerReviews = Product_Reviews::with(['user','product'])
            ->latest()
            ->take(3)
            ->get();

        // logged user wishlist
        $wishlistItems = collect();

        if(auth()->check())
            {
                $wishlist = auth()->user()
                    ->wishlist()
                    ->with('items')
                    ->first();


                if ($wishlist) {

                    $wishlistItems = $wishlist
                        ->items
                        ->keyBy('product_id');
                }
            }

        return view('frontpage.index', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'vendors' => $vendors,
            'productCount' => Product::count(),
            'vendorCount' => User::vendors()->count(),
            'wishlistItems' => $wishlistItems,
            'customerReviews' => $customerReviews,
            'freeShippingFrom' => ShippingRate::freeShippingFrom(),
        ]);
    }
}
