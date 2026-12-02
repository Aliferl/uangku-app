<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dompet', [WalletController::class, 'store'])->name('wallets.store');
    Route::put('/dompet/{wallet}', [WalletController::class, 'update'])->name('wallets.update');
    Route::delete('/dompet/{wallet}', [WalletController::class, 'destroy'])->name('wallets.destroy');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');
    Route::put('/transaksi/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transaksi/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
