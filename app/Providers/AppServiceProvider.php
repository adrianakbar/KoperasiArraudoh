<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\Purchase;
use App\Observers\ProductObserver;
use App\Observers\PurchaseObserver;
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
        Product::observe(ProductObserver::class);
        Purchase::observe(PurchaseObserver::class);
    }
}
