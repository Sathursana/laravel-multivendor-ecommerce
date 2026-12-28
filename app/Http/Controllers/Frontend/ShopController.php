<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function products(Request $request)
    {
        $products = Product::with(['category', 'vendor'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->q.'%');
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category'));
            })
            ->when($request->filled('vendor'), function ($query) use ($request) {
                $query->where('user_id', $request->integer('vendor'));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('shop.products', [
            'products' => $products,
            'categories' => Category::orderBy('category_name')->get(),
            'vendors' => User::vendors()->orderBy('name')->get(),
            'wishlistItems' => $this->wishlistItems(),
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['category', 'vendor', 'attributes']);

        $related = Product::with(['category', 'vendor'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('shop.show', [
            'product' => $product,
            'related' => $related,
            'wishlistItems' => $this->wishlistItems(),
        ]);
    }

    public function categories()
    {
        $categories = Category::parents()
            ->withCount('products')
            ->orderBy('category_name')
            ->get();

        if ($categories->isEmpty()) {
            $categories = Category::withCount('products')->orderBy('category_name')->get();
        }

        return view('shop.categories', compact('categories'));
    }

    public function category(Category $category)
    {
        $products = Product::with(['category', 'vendor'])
            ->where(function ($query) use ($category) {
                $query->where('category_id', $category->id);

                if ($category->children()->exists()) {
                    $query->orWhereIn('category_id', $category->children()->pluck('id'));
                }
            })
            ->latest()
            ->paginate(12);

        return view('shop.category', [
            'category' => $category,
            'products' => $products,
            'wishlistItems' => $this->wishlistItems(),
        ]);
    }

    public function vendor(User $user)
    {
        abort_unless($user->isVendor() || $user->isAdmin(), 404);

        $products = Product::with(['category', 'vendor'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12);

        return view('shop.vendor', [
            'store' => $user,
            'products' => $products,
            'wishlistItems' => $this->wishlistItems(),
        ]);
    }

    protected function wishlistItems()
    {
        if (! auth()->check()) {
            return collect();
        }

        $wishlist = Wishlist::with('items')->where('user_id', auth()->id())->first();
        return $wishlist?->items->keyBy('product_id') ?? collect();
    }

    public function product_details($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('shop.product_details', compact('product'));
    }
}
