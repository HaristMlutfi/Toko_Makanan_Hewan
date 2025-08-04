<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;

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
        Paginator::useBootstrap();
        View::composer('*', function ($view) {
            $cart = session()->get('cart', []);
            $totalHarga = 0;

            foreach ($cart as $item) {
                $totalHarga += $item['harga'] * $item['quantity'];
            }

            $view->with('cart', $cart)->with('totalHarga', $totalHarga);
        });
    }
}
