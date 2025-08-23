<?php

use App\Http\Controllers\MemberCardController;
use App\Http\Controllers\SavingsReceiptController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/member/{user}/card/print', [MemberCardController::class, 'printSingle'])
        ->name('member.card.print');
    
    Route::get('/member/cards/print', [MemberCardController::class, 'printMultiple'])
        ->name('member.cards.print');

    Route::get('/savings/{transaction}/print', [SavingsReceiptController::class, 'print'])
        ->name('savings.print');

    // Debug route
    Route::get('/debug-permissions', function () {
        $user = auth()->user();
        if (!$user) {
            return 'Not logged in';
        }

        $debug = [
            'user' => $user->only(['id', 'name', 'email']),
            'roles' => $user->roles->map(fn($role) => [
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name')
            ])
        ];

        return response()->json($debug);
    });
});
