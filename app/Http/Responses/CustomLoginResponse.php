<?php

namespace App\Http\Responses;

use App\Models\Roles;
use App\Models\UserRole;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class CustomLoginResponse implements LoginResponse
{
    public function toResponse($request): RedirectResponse
    {
        // Get user's role and redirect accordingly
        $user = Auth::user();
        
        if (!$user) {
            return new RedirectResponse('/anggota');
        }
        
        // Get user's first role using direct query
        $userRole = UserRole::where('user_id', $user->id)->first();
        
        if ($userRole) {
            $role = Roles::find($userRole->role_id);
            
            if ($role) {
                switch ($role->name) {
                    case 'admin':
                        return new RedirectResponse('/admin');
                    case 'anggota':
                    return new RedirectResponse('/anggota/anggota/product-sales');
                    case 'bendahara':
                        return new RedirectResponse('/bendahara');
                    case 'kepalayayasan':
                        return new RedirectResponse('/kepalayayasan');
                    default:
                        return new RedirectResponse('/anggota/anggota/product-sales');
                }
            }
        }
        
        return new RedirectResponse('/anggota/anggota/product-sales');
    }
}
