<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function show(): View
    {
        $vendor = auth()->user();

        return view('vendor.store.show', [
            'vendor' => $vendor,
            'productCount' => Product::where('user_id', $vendor->id)->count(),
            'stockCount' => (int) Product::where('user_id', $vendor->id)->sum('stock_quantity'),
            'orderCount' => Order::whereHas('items', function ($query) use ($vendor) {
                $query->where('vendor_id', $vendor->id);
            })->count(),
        ]);
    }

    public function edit(): View
    {
        return view('vendor.store.edit', [
            'vendor' => auth()->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:99'],
            'logo' => ImageUploader::rules(required: false),
        ], ImageUploader::messages('logo'));

        $vendor = $request->user();
        $vendor->name = $data['name'];
        $vendor->logo = ImageUploader::store($request->file('logo'), 'vendors', $vendor->logo);
        $vendor->save();

        return redirect()
            ->route('vendor.store.show')
            ->with('updated', $vendor->name);
    }
}
