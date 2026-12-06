<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('products.index'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class)->except('show');

    // Transaksi (e-Business)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/products/{product}/pesan', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/products/{product}/pesan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
    Route::post('/orders/{order}/ship', [OrderController::class, 'ship'])->name('orders.ship');
    Route::post('/orders/{order}/receive', [OrderController::class, 'receive'])->name('orders.receive');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Data & Modul SPK / BA
    Route::get('/spk', [AnalyticsController::class, 'spk'])->name('spk.index');
    Route::get('/ba', [AnalyticsController::class, 'ba'])->name('ba.index');
    Route::get('/data/pemasok', [DataController::class, 'pemasok'])->name('data.pemasok');
    Route::get('/data/penjualan-bulanan', [DataController::class, 'penjualanBulanan'])->name('data.penjualan');
});
