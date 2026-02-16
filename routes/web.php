<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;

// Jalur Tamu
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Jalur Admin
Route::middleware('auth')->group(function () {

    // Redirect Dashboard
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // Halaman Dashboard
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Master Kategori
    Route::resource('categories', CategoryController::class);

    // Master Produk 
    Route::resource('products', ProductController::class);
    Route::get('/products/barcode/{id}', [ProductController::class, 'printBarcode'])->name('products.barcode');

    // Transaksi Kasir
    Route::get('/kasir', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/kasir/search', [TransactionController::class, 'searchProduct'])->name('transactions.search');
    Route::post('/kasir/save', [TransactionController::class, 'store'])->name('transactions.store');
    
    // Cetak Struk
    Route::get('/transactions/struk/{id}', [TransactionController::class, 'printStruk'])->name('transactions.struk');

    // Cetak Resi
    Route::get('/transactions/label/{id}', [TransactionController::class, 'printLabel'])->name('transactions.label');

    // --- MODUL LAPORAN ---
    Route::get('/laporan', [TransactionController::class, 'index'])->name('reports.index');
    Route::get('/laporan/export', [TransactionController::class, 'export'])->name('reports.export');
    Route::delete('/laporan/{id}', [TransactionController::class, 'destroy'])->name('reports.destroy');

    // Logout System
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});