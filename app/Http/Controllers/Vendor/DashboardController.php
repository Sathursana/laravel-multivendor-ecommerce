<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $vendorId = auth()->id();
        $hasProducts = Schema::hasTable('products');
        $hasOrderItems = Schema::hasTable('order_items');

        $products = $hasProducts
            ? Product::with('category')->where('user_id', $vendorId)->latest()->take(5)->get()
            : collect();

        return view('vendor.dashboard', [
            'productCount' => $hasProducts ? Product::where('user_id', $vendorId)->count() : 0,
            'stockCount' => $hasProducts ? (int) Product::where('user_id', $vendorId)->sum('stock_quantity') : 0,
            'lowStockCount' => $hasProducts
                ? Product::where('user_id', $vendorId)->where('stock_quantity', '<=', 5)->count()
                : 0,
            'orderCount' => $hasOrderItems
                ? Order::whereHas('items', function ($query) use ($vendorId) {
                    $query->where('vendor_id', $vendorId);
                })->count()
                : 0,
            'products' => $products,
        ]);
    }
}
