<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    
    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

   // Route khusus ADMIN
Route::middleware(['auth', 'checkRole:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Halaman Dashboard Utama
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Manajemen Paket & Pelanggan
    Route::get('/packages', [AdminDashboardController::class, 'packages'])->name('packages');
    Route::get('/packages/create', [AdminDashboardController::class, 'createPackage'])->name('packages.create'); 
    Route::post('/packages/store', [AdminDashboardController::class, 'storePackage'])->name('packages.store');
    Route::get('/packages/{id}/edit', [AdminDashboardController::class, 'editPackage'])->name('packages.edit');
    Route::put('/packages/{id}', [AdminDashboardController::class, 'updatePackage'])->name('packages.update');
    Route::delete('/packages/{id}', [AdminDashboardController::class, 'deletePackage'])->name('packages.destroy');
    Route::get('/customers', [AdminDashboardController::class, 'customers'])->name('customers');
    
    // Riwayat Semua Transaksi
    Route::get('/transactions', [AdminDashboardController::class, 'allTransactions'])->name('all-transactions');
    
    // Update Status Transaksi 
    Route::patch('/transaction/{id}/update', [AdminDashboardController::class, 'update'])->name('transaction.update');
});

    // Route khusus USER
    Route::middleware(['checkRole:user'])->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        Route::prefix('orders')->name('order.')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('index');
            Route::get('/create/{package_id}', [OrderController::class, 'create'])->name('create');
            Route::post('/store', [OrderController::class, 'store'])->name('store');
            Route::get('/history', [OrderController::class, 'history'])->name('history');
        });
    });
});

require __DIR__.'/auth.php';