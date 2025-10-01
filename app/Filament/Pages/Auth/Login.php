<?php

namespace App\Filament\Pages\Auth;

use App\Models\Roles;
use App\Models\UserRole;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Login extends BaseLogin
{
    /**
     * Get the redirect URL after successful authentication.
     * This method is called by Filament after login.
     */
    protected function getRedirectUrl(): string
    {
        $user = Auth::user();
        
        if (!$user) {
            Log::warning('Login: No authenticated user found');
            return '/anggota/simpanan';
        }
        
        Log::info('Login: Processing redirect for user', [
            'user_id' => $user->id, 
            'email' => $user->email
        ]);
        
        // Get user's role using UserRole model
        $userRole = UserRole::where('user_id', $user->id)->first();
        
        if ($userRole) {
            $role = Roles::find($userRole->role_id);
            
            if ($role) {
                $redirectUrl = match ($role->name) {
                    'admin' => '/admin',
                    'anggota' => '/anggota/simpanan',
                    'bendahara' => '/bendahara',
                    'kepala_yayasan', 'kepalayayasan' => '/kepalayayasan/financial-report',
                    default => '/anggota/simpanan'
                };
                
                Log::info('Login: Redirecting user', [
                    'user_id' => $user->id,
                    'role' => $role->name,
                    'redirect_url' => $redirectUrl
                ]);
                
                return $redirectUrl;
            }
        }
        
        Log::warning('Login: No role found for user, using default redirect', [
            'user_id' => $user->id
        ]);
        
        // Default fallback
        return '/anggota/simpanan';
    }
}
