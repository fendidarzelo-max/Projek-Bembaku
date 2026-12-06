<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SpkController;
use Illuminate\Support\Facades\Route;

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/products/{product}/pesan', [OrderController::class, 'create'])->name('orders.create');
Route::post('/products/{product}/pesan', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
Route::post('/orders/{order}/ship', [OrderController::class, 'ship'])->name('orders.ship');
Route::post('/orders/{order}/complete', [OrderController::class, 'complete'])->name('orders.complete');
Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

Route::get('/spk', [SpkController::class, 'index'])->name('spk.index');
Route::get('/data/spk-suppliers', [SpkController::class, 'apiSuppliers'])->name('api.spk.suppliers');
Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');