<?php

namespace App\Providers\Filament;

use App\View\Components\CustomBrand;
use App\Http\Responses\CustomLogoutResponse;
use App\Http\Responses\CustomLoginResponse;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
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

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('/admin')
            ->login()
            ->colors([
                'primary' => Color::Green,
            ])
            ->favicon(asset('img/logo-arroudhoh.png'))
            ->brandName('Koperasi Ar-Raudhoh - Admin')
            ->resources([
                \App\Filament\Resources\UserResource::class,
                \App\Filament\Resources\ProductResource::class,
                \App\Filament\Resources\ProductCategoryResource::class,
                \App\Filament\Resources\ProductPurchaseResource::class,
                \App\Filament\Resources\ProductSalesResource::class,
                \App\Filament\Resources\StockMovementLogResource::class,
                \App\Filament\Resources\SavingResource::class,
                \App\Filament\Resources\SavingsTypeResource::class,
                \App\Filament\Resources\SystemSettingResource::class,
                \App\Filament\Resources\RoleResource::class,
                \App\Filament\Resources\PermissionResource::class,
                \App\Filament\Resources\UserRoleResource::class,
                \App\Filament\Resources\LoanResource::class,
                \App\Filament\Resources\LoanTypeResource::class,
                \App\Filament\Resources\ExpenseResource::class,
                \App\Filament\Resources\ExpenseCategoryResource::class,
                \App\Filament\Resources\ActivityLogResource::class,
                \App\Filament\Resources\AuthLogResource::class,
                \App\Filament\Resources\DataChangeLogResource::class,
            ])
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->brandLogo(fn() => view('components.custom-brand', [
                'logo' => asset('img/logo-arroudhoh.png'),
                'title' => 'Koperasi Ar-Raudhoh',
            ]))
            ->renderHook('panels::head.end', fn () => view('filament.head'))
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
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
                \App\Http\Middleware\RedirectBasedOnRole::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
