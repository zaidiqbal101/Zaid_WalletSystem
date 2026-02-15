<?php

// use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WalletController;


Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [WalletController::class, 'index'])
        ->name('dashboard');

    Route::post('/wallet/send', [WalletController::class, 'sendGift'])
        ->name('wallet.send');
});

require __DIR__.'/auth.php';
