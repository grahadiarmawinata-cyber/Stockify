<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\ProfileController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Semua fitur yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data Master
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('products', ProductController::class);

    // Transaksi Barang Masuk
    Route::resource('stock-ins', StockInController::class)
        ->only(['index', 'create', 'store']);

    // Transaksi Barang Keluar
    Route::resource('stock-outs', StockOutController::class)
        ->only(['index', 'create', 'store']);

    // Riwayat Transaksi
    Route::get('/transactions/history', [
        TransactionHistoryController::class,
        'index'
    ])->name('transactions.history');

    // Profil Pengguna Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Route autentikasi Breeze
require __DIR__.'/auth.php';
