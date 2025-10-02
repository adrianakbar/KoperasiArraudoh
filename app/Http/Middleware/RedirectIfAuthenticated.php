<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserRole;
use App\Models\Roles;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     * Redirect authenticated users away from login page to their dashboard.
     */
    public function handle(Request $request, Closure $next)
    {
        // Only redirect if user is on root path or login path
        if (Auth::check() && ($request->is('/') || $request->is('login'))) {
            $user = Auth::user();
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
                    
                    return redirect($redirectUrl);
                }
            }
            
            return redirect('/anggota/simpanan');
        }
        
        return $next($request);
    }
}
