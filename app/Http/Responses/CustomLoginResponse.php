<?php

namespace App\Http\Responses;

use App\Models\Roles;
use App\Models\UserRole;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CustomLoginResponse implements LoginResponse
{
    public function toResponse($request): RedirectResponse|Response
    {
        // Get user and determine redirect URL based on role
        $user = Auth::user();
        
        if (!$user) {
            Log::warning('CustomLoginResponse: No authenticated user found');
            return redirect('/anggota/simpanan');
        }
        
        Log::info('CustomLoginResponse: Processing login for user', ['user_id' => $user->id, 'email' => $user->email]);
        
        // Get user's role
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
                
                Log::info('CustomLoginResponse: Redirecting user', [
                    'user_id' => $user->id,
                    'role' => $role->name,
                    'redirect_url' => $redirectUrl
                ]);
                
                // Clear any existing session data that might interfere
                Session::forget('intended');
                Session::save();
                
                return redirect($redirectUrl);
            }
        }
        
        Log::warning('CustomLoginResponse: No role found for user, using default redirect', ['user_id' => $user->id]);
        
        // Default fallback
        Session::forget('intended');
        Session::save();
        return redirect('/anggota/simpanan');
    }
}
