<?php

use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:api');

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/customer/register', [CustomerAuthController::class, 'register'])->name('customer.register');
    Route::post('/customer/login', [CustomerAuthController::class, 'login'])->name('customer.login');
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::middleware('auth:customer')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])
        ->middleware('permission:orders.view-own,customer')->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->middleware('permission:orders.view-own,customer')->name('orders.show');
    Route::post('/orders', [OrderController::class, 'store'])
        ->middleware('permission:orders.create,customer')->name('orders.store');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])
        ->middleware('permission:orders.cancel,customer')->name('orders.cancel');
});
