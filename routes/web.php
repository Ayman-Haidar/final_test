<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admins/login');

Route::prefix('admins')->name('admins.')->group(function () {
    Route::view('/login', 'admin.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::post('/products', [ProductController::class, 'store'])->middleware('permission:products.create,admin')->name('products.store');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('permission:products.delete,admin')->name('products.destroy');

        Route::get('/orders', [OrderController::class, 'index'])->middleware('permission:orders.view-all,admin')->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->middleware('permission:orders.view-all,admin')->name('orders.show');
        Route::patch('/orders/{order}/confirm', [OrderController::class, 'confirm'])->middleware('permission:orders.confirm,admin')->name('orders.confirm');
    });
});
