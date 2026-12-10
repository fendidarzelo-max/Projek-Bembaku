<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SpkController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/excel', [DashboardController::class, 'downloadExcel'])->name('dashboard.excel');
    Route::resource('products', ProductController::class)->except('show');

    // Transaksi (e-Business)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/products/{product}/pesan', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/products/{product}/pesan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
    Route::post('/orders/{order}/ship', [OrderController::class, 'ship'])->name('orders.ship');
    Route::post('/orders/{order}/receive', [OrderController::class, 'receive'])->name('orders.receive');
    Route::post('/orders/{order}/complete', [OrderController::class, 'receive'])->name('orders.complete');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/review', [OrderController::class, 'review'])->name('orders.review');

    // Modul SPK dan BA
    Route::get('/spk', [SpkController::class, 'index'])->name('spk.index');
    Route::get('/spk/excel', [SpkController::class, 'downloadExcel'])->name('spk.excel');
    Route::get('/data/spk-suppliers', [SpkController::class, 'apiSuppliers'])->name('api.spk.suppliers');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/ba', [AnalyticsController::class, 'index'])->name('ba.index');
    Route::get('/data/pemasok', [DataController::class, 'pemasok'])->name('data.pemasok');
    Route::get('/data/penjualan-bulanan', [DataController::class, 'penjualanBulanan'])->name('data.penjualan');
});
