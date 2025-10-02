<?php

namespace App\Providers\Filament;

use App\Http\Responses\CustomLogoutResponse;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class BendaharaPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('bendahara')
            ->path('/bendahara')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->favicon(asset('img/logo-arroudhoh.png'))
            ->brandName('Koperasi Ar-Raudhoh - Bendahara')
            ->resources([
                \App\Filament\Resources\ProductPurchaseResource::class,
                \App\Filament\Resources\ProductSalesResource::class,
                \App\Filament\Resources\StockMovementLogResource::class,

                \App\Filament\Resources\LoanResource::class,
                \App\Filament\Resources\LoanTypeResource::class,
                \App\Filament\Resources\ExpenseResource::class,
                \App\Filament\Resources\ExpenseCategoryResource::class,

                \App\Filament\Resources\SavingResource::class,
                \App\Filament\Resources\SavingsTypeResource::class,

            ])
            ->pages([
                // Remove Dashboard, only reports
                \App\Filament\Pages\FinancialReport::class,
                \App\Filament\Pages\ShuReport::class,
                \App\Filament\Pages\LoanReport::class,
                \App\Filament\Pages\InventoryReport::class,
                \App\Filament\Pages\SavingsReport::class,
                \App\Filament\Pages\ExpenseReport::class,
                \App\Filament\Pages\MonthlyPurchaseReport::class,
            ])
            ->brandLogo(fn() => view('components.custom-brand', [
                'logo' => asset('img/logo-arroudhoh.png'),
                'title' => 'Koperasi Ar-Raudhoh',
            ]))
            ->renderHook('panels::head.end', fn () => view('filament.head'))
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
