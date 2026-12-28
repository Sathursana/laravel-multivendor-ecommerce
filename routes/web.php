<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DiscountController as AdminDiscountController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductAttributesController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ShippingRateController;
use App\Http\Controllers\Auth\VendorRegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\NewsletterSubscriberController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PayHereController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopperDashboardController;
use App\Http\Controllers\vendor\CategoryController as VendorCategoryController;
use App\Http\Controllers\Vendor\DashboardController as VendorDashboardController;
use App\Http\Controllers\Vendor\OrderController as VendorOrderController;
use App\Http\Controllers\Vendor\ProductController as VendorProductController;
use App\Http\Controllers\Vendor\StoreController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');

Route::get('/products', [ShopController::class, 'products'])->name('shop.products');
Route::get('/products/{product}', [ShopController::class, 'show'])->name('shop.product');
Route::get('/categories', [ShopController::class, 'categories'])->name('shop.categories');
Route::get('/categories/{category}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/vendors/{user}', [ShopController::class, 'vendor'])->name('shop.vendor');
Route::get('/product/{slug}', [ShopController::class, 'product_details'])
    ->name('shop.product.details');

Route::post(
    '/payment/payhere/notify',
    [
        PayHereController::class,
        'notify'
    ]
)->name('payhere.notify');

Route::get('/dashboard', function () {
    $user = auth()->user()->loadMissing('role');
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if ($user->isVendor()) {
        return redirect()->route('vendor.dashboard');
    }
    return app(ShopperDashboardController::class)->index();
})->middleware(['auth'])->name('dashboard');

Route::post('/newsletter/subscribe', [
    NewsletterSubscriberController::class,
    'store'
])->name('newsletter.subscribe');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/product-review', [ProductReviewController::class,'store'])->name('product.review.store');

    // payment
    Route::get('/payment/payhere/{order}',[PayHereController::class,'checkout'])->name('payhere.checkout');
    Route::get('/payment/payhere/{order}/success',[PayHereController::class,'success'])->name('payhere.success');
    Route::get('/payment/payhere/{order}/cancel',[PayHereController::class,'cancel'])->name('payhere.cancel');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index']);

    // categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // product attributes
    Route::get('/product-attributes', [ProductAttributesController::class, 'index'])->name('product-attributes.index');
    Route::get('/product-attributes/create', [ProductAttributesController::class, 'create'])->name('product-attributes.create');
    Route::post('/product-attributes', [ProductAttributesController::class, 'store'])->name('product-attributes.store');
    Route::get('/product-attributes/{product_attribute}/edit', [ProductAttributesController::class, 'edit'])->name('product-attributes.edit');
    Route::put('/product-attributes/{product_attribute}', [ProductAttributesController::class, 'update'])->name('product-attributes.update');
    Route::delete('/product-attributes/{product_attribute}', [ProductAttributesController::class, 'destroy'])->name('product-attributes.destroy');

    // discounts
    Route::resource('discounts', AdminDiscountController::class)->except('show');
    Route::patch('discounts/{discount}/toggle-status', [AdminDiscountController::class, 'toggleStatus'])->name('discounts.toggle-status');

    // shipping amounts
    Route::get('/shipping', [ShippingRateController::class, 'edit'])->name('shipping.edit');
    Route::put('/shipping', [ShippingRateController::class, 'update'])->name('shipping.update');

    // orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
});

// vendor
Route::middleware('guest')->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/register', [VendorRegisterController::class, 'create'])->name('register');
    Route::post('/register', [VendorRegisterController::class, 'store'])->name('register.store');
});

Route::middleware(['auth', 'vendor'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/', [VendorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [VendorDashboardController::class, 'index']);
    Route::get('/store', [StoreController::class, 'show'])->name('store.show');
    Route::get('/store/edit', [StoreController::class, 'edit'])->name('store.edit');
    Route::put('/store', [StoreController::class, 'update'])->name('store.update');

    // category
    Route::get('/categories', [VendorCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [VendorCategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [VendorCategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [VendorCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [VendorCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [VendorCategoryController::class, 'destroy'])->name('categories.destroy');

    // products
    Route::get('/products', [VendorProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [VendorProductController::class, 'create'])->name('products.create');
    Route::post('/products', [VendorProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [VendorProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [VendorProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [VendorProductController::class, 'destroy'])->name('products.destroy');

    // orders
    Route::get('/orders', [VendorOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [VendorOrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/item/{orderItem}', [VendorOrderController::class, 'update'])->name('orders.update');
});

// user
Route::middleware(['auth', 'shopper'])->group(function () {

    // wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/item/{wishlistItem}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::delete('/wishlist', [WishlistController::class, 'clear'])->name('wishlist.clear');

    // cart
    Route::get('/cart',[CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{product}',[CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/item/{cartItem}',[CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/item/{cartItem}',[CartController::class, 'destroy'])->name('cart.destroy');
    Route::delete('/cart',[CartController::class, 'clear'])->name('cart.clear');

    // discount
    Route::post('/discount/apply', [DiscountController::class, 'apply'])->name('discount.apply');
    Route::delete('/discount/remove', [DiscountController::class, 'remove'])->name('discount.remove');

    // checkout + orders
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});


require __DIR__.'/auth.php';
