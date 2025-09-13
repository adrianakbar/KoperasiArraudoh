<?php

namespace App\Providers\Filament;

use App\Http\Responses\CustomLoginResponse;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class LoginPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('login')
            ->path('/login')
            ->login()
            ->colors([
                'primary' => Color::Green,
            ])
            ->favicon(asset('img/logo-arroudhoh.png'))
            ->brandName('Koperasi Ar-Raudhoh')
            ->brandLogo(fn() => view('components.custom-brand', [
                'logo' => asset('img/logo-arroudhoh.png'),
                'title' => 'Koperasi Ar-Raudhoh',
            ]))
            ->renderHook('panels::head.end', fn () => view('filament.head'))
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
        
        // Bind custom login response
        $this->app->bind(LoginResponse::class, CustomLoginResponse::class);
    }
}
