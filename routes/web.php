<?php

use App\Http\Controllers\MemberCardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/member/{user}/card/print', [MemberCardController::class, 'printSingle'])
        ->name('member.card.print');
    
    Route::get('/member/cards/print', [MemberCardController::class, 'printMultiple'])
        ->name('member.cards.print');
});
