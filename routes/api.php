<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Categories
Route::get('/categories', [CategoryController::class,'index']);
Route::get('/categories/{category}', [CategoryController::class,'show']);

// Products
Route::get('/products', [ProductController::class,'index']);
Route::get('/products/{product}', [ProductController::class,'show']);

// Public - view reviews
Route::get('/products/{product}/reviews', [ReviewController::class,'index']);


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Cart
    Route::get('/cart', [CartController::class,'index']);
    Route::post('/cart', [CartController::class,'store']);
    Route::put('/cart/{item}', [CartController::class,'update']);
    Route::delete('/cart/{item}', [CartController::class,'destroy']);
    Route::delete('/cart', [CartController::class,'clear']);

    // Reviews
    Route::put('/reviews/{review}', [ReviewController::class,'update']);
    Route::delete('/reviews/{review}', [ReviewController::class,'destroy']);

    //checkout + order
    Route::post('/checkout', [CheckoutController::class,'store']);
    Route::get('/orders', [OrderController::class,'index']);
    Route::get('/orders/{order}', [OrderController::class,'show']);

    // payment
    Route::get('/orders/{order}/payment', [PaymentController::class,'show']);


});
