<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// ==== Guest routes ====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// ==== Authenticated routes ====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Produk - permission dicek per-aksi, data difilter per cabang di controller
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index')->middleware('permission:produk.view');
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create')->middleware('permission:produk.create');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store')->middleware('permission:produk.create');
    Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit')->middleware('permission:produk.update');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update')->middleware('permission:produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy')->middleware('permission:produk.delete');

    // Cabang - hanya admin (permission cabang.manage cuma dimiliki role admin)
    Route::resource('cabang', CabangController::class)->except(['show'])->middleware('permission:cabang.manage');

    // Users - hanya admin
    Route::resource('users', UserController::class)->except(['show'])->middleware('permission:user.manage');

    // Activity Log - hanya admin
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('logs.index')->middleware('permission:log.view');
});
