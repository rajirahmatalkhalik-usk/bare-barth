<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        // ID produk favorit milik user (dipakai untuk ikon hati di kartu produk)
        View::composer(['partials.product-card', 'product-detail'], function ($view) {
            $view->with('favoriteIds', once(fn () => auth()->check()
                ? auth()->user()->favorites()->pluck('product_id')->all()
                : []));
        });
    }
}
