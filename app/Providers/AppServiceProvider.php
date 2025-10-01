<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\User;
use App\Models\Loan;
use App\Models\CashFlow;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Observers\ProductObserver;
use App\Observers\PurchaseObserver;
use App\Observers\SaleObserver;
use App\Observers\AuditTrailObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Remove custom login response binding - using hooks instead
        // $this->app->bind(
        //     \Filament\Http\Responses\Auth\Contracts\LoginResponse::class,
        //     \App\Http\Responses\CustomLoginResponse::class
        // );
        
        $this->app->bind(
            \Filament\Http\Responses\Auth\Contracts\LogoutResponse::class,
            \App\Http\Responses\CustomLogoutResponse::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Registrasi observer dengan cara eksplisit
        Product::observe(ProductObserver::class);
        Purchase::observe(PurchaseObserver::class);
        Sale::observe(SaleObserver::class);
        
        // Register Audit Trail Observer for all relevant models
        User::observe(AuditTrailObserver::class);
        Product::observe(AuditTrailObserver::class);
        Purchase::observe(AuditTrailObserver::class);
        Sale::observe(AuditTrailObserver::class);
        Loan::observe(AuditTrailObserver::class);
        CashFlow::observe(AuditTrailObserver::class);
        Expense::observe(AuditTrailObserver::class);
        ExpenseCategory::observe(AuditTrailObserver::class);
    }
}
