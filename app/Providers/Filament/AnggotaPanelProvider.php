<?php

namespace App\Providers\Filament;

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
use App\Http\Responses\CustomLogoutResponse;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AnggotaPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('anggota')
            ->path('/anggota')
            ->colors([
                'primary' => Color::Blue,
            ])
            ->favicon(asset('img/logo-arroudhoh.png'))
            ->brandName('Koperasi Ar-Raudhoh - Anggota')
            ->resources([
                \App\Filament\Resources\Anggota\ProductSalesResource::class,
                \App\Filament\Resources\Anggota\SavingResource::class,
                \App\Filament\Resources\Anggota\LoanResource::class,
            ])
            // Remove dashboard discovery and pages
            ->brandLogo(fn() => view('components.custom-brand', [
                'logo' => asset('img/logo-arroudhoh.png'),
                'title' => 'Koperasi Ar-Raudhoh',
            ]))
            ->renderHook('panels::head.end', fn () => view('filament.head'))
            // Remove widgets discovery and default widgets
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
    
    public function register(): void
    {
        parent::register();
        
        // Bind custom logout response
        $this->app->bind(LogoutResponse::class, CustomLogoutResponse::class);
    }
}
