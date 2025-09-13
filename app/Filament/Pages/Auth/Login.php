<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Validation\ValidationException;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;

class Login extends BaseLogin
{
    public function authenticate(): ?LoginResponse
    {
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            throw ValidationException::withMessages([
                'data.email' => __('filament-panels::pages/auth/login.messages.throttled', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]),
            ]);
        }

        $data = $this->form->getState();

        if (! auth()->attempt($this->getCredentialsFromFormData($data), $data['remember'] ?? false)) {
            throw ValidationException::withMessages([
                'data.email' => __('filament-panels::pages/auth/login.messages.failed'),
            ]);
        }

        session()->regenerate();

        // Get user's role and redirect accordingly
        $user = auth()->user();
        $primaryRole = $user->roles()->first();
        
        if ($primaryRole) {
            switch ($primaryRole->name) {
                case 'admin':
                    return redirect('/admin');
                case 'anggota':
                    return redirect('/anggota');
                case 'bendahara':
                    return redirect('/bendahara');
                case 'kepalayayasan':
                    return redirect('/kepalayayasan');
                default:
                    return redirect('/anggota');
            }
        }
        
        return redirect('/anggota');
    }
}
