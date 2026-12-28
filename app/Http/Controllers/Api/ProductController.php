<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()->with(['category','user'])
        ->withAvg('reviews','rating')
        ->withCount('reviews')
        ->latest()
        ->paginate(12);

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully.',
            'data' => $products,
        ]);
    }

    public function show(Product $product)
    {
        $product->load([
            'category',
            'user',
            'attributes',
            'reviews.user',
        ]);

         $product->loadAvg(
            'reviews',
            'rating'
        );

        $product->loadCount('reviews');

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved successfully.',
            'data' => $product,
        ]);
    }

}
