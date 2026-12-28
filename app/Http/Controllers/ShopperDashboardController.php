<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\View\View;

class ShopperDashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $cart = Cart::with('items')->where('user_id', $user->id)->first();
        $wishlist = Wishlist::withCount('items')->where('user_id', $user->id)->first();

        return view('dashboard', [
            'orderCount' => Order::where('user_id', $user->id)->count(),
            'wishlistCount' => $wishlist?->items_count ?? 0,
            'cartCount' => $cart?->items->sum('quantity') ?? 0,
            'recentOrders' => Order::where('user_id', $user->id)->latest()->take(5)->get(),
        ]);
    }
}
