<?php

use App\Http\Controllers\MemberCardController;
use App\Http\Controllers\SavingsReceiptController;
use App\Http\Controllers\SalePrintController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\UserRole;
use App\Models\Roles;

// API route untuk mengecek role dan redirect
Route::get('/check-auth-redirect', function () {
    if (!Auth::check()) {
        return response()->json(['redirect' => '/login']);
    }
    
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
            
            return response()->json(['redirect' => $redirectUrl]);
        }
    }
    
    return response()->json(['redirect' => '/anggota/simpanan']);
});

// Root route hanya untuk redirect user yang sudah login
Route::get('/home', function () {
    // If user is authenticated, redirect based on role
    if (Auth::check()) {
        $user = Auth::user();
        
        // Get user's role using the UserRole model
        $userRole = UserRole::where('user_id', $user->id)->first();
        
        if ($userRole) {
            $role = Roles::find($userRole->role_id);
            
            if ($role) {
                switch ($role->name) {
                    case 'admin':
                        return redirect('/admin');
                    case 'anggota':
                        return redirect('/anggota/simpanan');
                    case 'bendahara':
                        return redirect('/bendahara');
                    case 'kepala_yayasan':
                    case 'kepalayayasan':
                        return redirect('/kepalayayasan/financial-report');
                    default:
                        return redirect('/anggota/simpanan');
                }
            }
        }
        return redirect('/anggota/simpanan');
    }
    // If not authenticated, show login page
    return redirect('/login');
});

// Redirect /login to main login panel - tidak perlu karena Filament menanganinya
// Route::get('/login', function () {
//     return redirect('/');
// });

Route::middleware('auth')->group(function () {
    Route::get('/member/{user}/card/print', [MemberCardController::class, 'printSingle'])
        ->name('member.card.print');
    
    Route::get('/member/cards/print', [MemberCardController::class, 'printMultiple'])
        ->name('member.cards.print');

    Route::get('/savings/{transaction}/print', [SavingsReceiptController::class, 'print'])
        ->name('savings.print');

    Route::get('/sales/{sale}/print', [SalePrintController::class, 'print'])
    ->name('sales.print');


    // Debug route
    Route::get('/debug-permissions', function () {
        $user = Auth::user();
        if (!$user) {
            return 'Not logged in';
        }

        $debug = [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email
            ],
            'roles' => $user->roles->map(fn($role) => [
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name')
            ])
        ];

        return response()->json($debug);
    });
});

// Debug route for testing login redirect
Route::get('/test-login-redirect/{email}', function ($email) {
    $user = \App\Models\User::where('email', $email)->first();
    
    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }
    
    // Simulate login
    Auth::login($user);
    
    // Create instance of CustomLoginResponse
    $loginResponse = new \App\Http\Responses\CustomLoginResponse();
    $request = request();
    
    // Get the response
    $response = $loginResponse->toResponse($request);
    
    return response()->json([
        'user' => $user->email,
        'response_type' => get_class($response),
        'redirect_url' => $response instanceof \Illuminate\Http\RedirectResponse ? $response->getTargetUrl() : 'N/A',
        'logs' => 'Check storage/logs/laravel.log for detailed logs'
    ]);
});
