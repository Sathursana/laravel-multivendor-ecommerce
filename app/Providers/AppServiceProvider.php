<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Wishlist;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer(
            'layouts.frontend',
            function ($view) {

                $cartCount = 0;
                $wishlistCount = 0;

                if (auth()->check() && auth()->user()->canShop()) {
                    $cart = Cart::with('items')
                        ->where(
                            'user_id',
                            auth()->id()
                        )->first();

                    $cartCount = 0;

                    if ($cart) {
                        $cartCount = $cart->items->count();
                    }

                    $wishlist = Wishlist::withCount(
                        'items'
                    )
                        ->where(
                            'user_id',
                            auth()->id()
                        )
                        ->first();

                    if ($wishlist) {

                        $wishlistCount =
                            $wishlist->items_count;
                    }
                }

                $view->with([
                    'cartCount' => $cartCount,
                    'wishlistCount' => $wishlistCount,
                ]);
            }
        );
    }
}
