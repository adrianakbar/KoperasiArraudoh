<?php

use App\Http\Controllers\MemberCardController;
use App\Http\Controllers\SavingsReceiptController;
use App\Http\Controllers\SalePrintController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Redirect root to login
Route::get('/', function () {
    // If user is authenticated, redirect based on role
    if (Auth::check()) {
        $user = Auth::user();
        $primaryRole = $user->roles()->first();
        
        if ($primaryRole) {
            switch ($primaryRole->name) {
                case 'admin':
                    return redirect('/admin');
                case 'anggota':
                    return redirect('/anggota/anggota/product-sales');
                case 'bendahara':
                    return redirect('/bendahara');
                case 'kepalayayasan':
                    return redirect('/kepalayayasan');
                default:
                    return redirect('/anggota/anggota/product-sales');
            }
        }
        return redirect('/anggota/anggota/product-sales');
    }
    // If not authenticated, redirect to login page
    return redirect('/login');
});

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
