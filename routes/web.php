<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Wallet
Route::middleware('throttle:30,1')->group(function () {
    // Wallet Deposite
    Route::get('wallets/add', [WalletController::class, 'add'])->name('wallets.add');
    Route::post('wallets/deposite', [WalletController::class, 'deposite'])->name('wallets.deposite');

    // Wallet Withdraw
    Route::get('wallets/withdraw', [WalletController::class, 'show'])->name('wallets.withdraw');
    Route::put('wallets/withdraw', [WalletController::class, 'withdraw'])->name('wallets.withdraw');

    // Wallet Transfer
    Route::get('wallets/transfer', [WalletController::class, 'transferShow'])->name('wallets.transfer');
    Route::put('wallets/transfer', [WalletController::class, 'transfer'])->name('wallets.transfer');
});

require __DIR__.'/auth.php';
