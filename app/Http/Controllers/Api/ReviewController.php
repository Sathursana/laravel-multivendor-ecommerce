<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Product_Reviews;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
   public function index(Product $product)
    {
        $reviews = $product->reviews()
            ->with('user')
            ->latest()
            ->paginate(10);

        $averageRating = $product->reviews()->avg('rating') ?? 0;

        return response()->json([
            'success' => true,
            'message' => 'Reviews retrieved successfully.',
            'data' => [
                'average_rating' => round($averageRating, 1),
                'review_count' => $product->reviews()->count(),
                'reviews' => $reviews,
            ],
        ]);
    }

    public function store(Request $request, Product $product)
    {
        $user = $request->user();

        if (! $user->canShop()) {
            return response()->json([
                'success' => false,
                'message' => 'Only customers can submit product reviews.',
            ], 403);
        }

        if ($product->user_id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot review your own product.',
            ], 422);
        }

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
        ]);

        $existingReview = Product_Reviews::where('product_id', $product->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingReview) {
            return response()->json([
                'success' => false,
                'message' => 'You have already reviewed this product.',
            ], 422);
        }

        $review = Product_Reviews::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => $data['rating'],
            'review' => $data['review'],
        ]);

        $review->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully.',
            'data' => $review,
        ], 201);
    }

    public function update(Request $request, Product_Reviews $review)
    {
        if ($review->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only update your own review.',
            ], 403);
        }

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
        ]);

        $review->update([
            'rating' => $data['rating'],
            'review' => $data['review'],
        ]);

        $review->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Review updated successfully.',
            'data' => $review,
        ]);
    }

    public function destroy(Request $request, Product_Reviews $review)
    {
        if ($review->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete your own review.',
            ], 403);
        }

        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully.',
        ]);
    }
}
