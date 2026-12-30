<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\FcmController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/customer/register', [CustomerAuthController::class, 'register'])->name('customer.register');
    Route::post('/customer/login', [CustomerAuthController::class, 'login'])->name('customer.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('api.admin.login');
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::middleware('auth:customer')->group(function () {
    Route::post('/fcm/test', [FcmController::class, 'sendTest'])->middleware('throttle:10,1')->name('fcm.test');

    Route::get('/orders', [OrderController::class, 'index'])
        ->middleware('permission:orders.view-own,customer')->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->middleware('permission:orders.view-own,customer')->name('orders.show');
    Route::post('/orders', [OrderController::class, 'store'])
        ->middleware('permission:orders.create,customer')->name('orders.store');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])
        ->middleware('permission:orders.cancel,customer')->name('orders.cancel');
});

Route::prefix('admin')->name('api.admin.')->middleware('auth:admin-api')->group(function () {
    Route::post('/products', [ProductController::class, 'store'])
        ->middleware('permission:products.create,admin-api')->name('products.store');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->middleware('permission:products.delete,admin-api')->name('products.destroy');

    Route::get('/orders', [AdminOrderController::class, 'index'])
        ->middleware('permission:orders.view-all,admin-api')->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
        ->middleware('permission:orders.view-all,admin-api')->name('orders.show');
    Route::patch('/orders/{order}/confirm', [AdminOrderController::class, 'confirm'])
        ->middleware('permission:orders.confirm,admin-api')->name('orders.confirm');
});
