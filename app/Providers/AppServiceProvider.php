<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;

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
        View::composer('components.customer-layout', function ($view) {

            $cart = Cart::where('session_id', session()->getId())
                ->where('status', 'active')
                ->with('items')
                ->first();

            $cartCount = $cart
                ? $cart->items->sum('quantity')
                : 0;

            $view->with('cartCount', $cartCount);
        });
    }
}
