<?php

namespace App\Http\Responses;

use App\Models\Roles;
use App\Models\UserRole;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CustomLoginResponse implements LoginResponse
{
    public function toResponse($request): RedirectResponse
    {
        // Get user's role and redirect accordingly
        $user = Auth::user();
        
        Log::info('CustomLoginResponse: User login', ['user_id' => $user?->id, 'user_email' => $user?->email]);
        
        if (!$user) {
            Log::warning('CustomLoginResponse: No authenticated user found, redirecting to anggota');
            return new RedirectResponse('/anggota/simpanan');
        }
        
        // Get user's first role using direct query
        $userRole = UserRole::where('user_id', $user->id)->first();
        
        if ($userRole) {
            $role = Roles::find($userRole->role_id);
            
            Log::info('CustomLoginResponse: User role found', ['role_name' => $role?->name, 'role_id' => $role?->id]);
            
            if ($role) {
                $redirectUrl = match ($role->name) {
                    'admin' => '/admin',
                    'anggota' => '/anggota/simpanan',
                    'bendahara' => '/bendahara',
                    'kepala_yayasan', 'kepalayayasan' => '/kepalayayasan/financial-report',
                    default => '/anggota/simpanan'
                };
                
                Log::info('CustomLoginResponse: Redirecting to panel', ['role' => $role->name, 'url' => $redirectUrl]);
                
                // Force session regeneration and clear intended URL
                Session::regenerate();
                Session::forget('url.intended');
                
                // Create simple redirect response
                return new RedirectResponse($redirectUrl);
            }
        }
        
        // Default fallback
        Log::warning('CustomLoginResponse: No role found, redirecting to default anggota');
        Session::regenerate();
        
        // Check for intended URL, otherwise redirect to anggota
        $intendedUrl = Session::get('url.intended', '/anggota/simpanan');
        Session::forget('url.intended');
        return new RedirectResponse($intendedUrl);
    }
}
