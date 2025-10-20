<?php

use App\Http\Controllers\FormController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:seller'])->group(function () {
    Route::resource('seller', SellerController::class);
    Route::resource('seller/produk', ProductController::class);
    Route::resource('seller/edit', ProductController::class);
    Route::resource('seller/update', ProductController::class);
});

Route::middleware(['auth', 'verified', 'role:seller'])->group(function () {
    Route::resource('pemesanan', PemesananController::class);
    Route::put('pemesanan/{pemesanan}/update-status', [PemesananController::class, 'updateStatus'])->name('Pemesanan.updateStatus');
});

route::resource('form', FormController::class);
require __DIR__.'/auth.php';
