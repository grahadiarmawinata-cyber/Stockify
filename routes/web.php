<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\TransactionHistoryController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Pengelolaan kategori barang
    Route::resource('categories', CategoryController::class)
        ->except(['show']);
    // Pengelolaan supplier
    Route::resource('suppliers', SupplierController::class)
        ->except(['show']);
    // Pengelolaan produk
    Route::resource('products', ProductController::class)->except(['show']);
    // Pengelolaan barang masuk
    Route::resource('stock-ins', StockInController::class)->only([
    'index',
    'create',
    'store'
]);
    // Pengelolaan barang keluar
    Route::resource('stock-outs', StockOutController::class)->only([
        'index',
        'create',
        'store'
    ]);
    // Riwayat transaksi
    Route::get('/transactions/history', [TransactionHistoryController::class, 'index'])
    ->name('transactions.history');
    
});
