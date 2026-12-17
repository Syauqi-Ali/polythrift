<?php

use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\Payment\TransactionController as PaymentTransactionController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\UserAddressController;
use App\Http\Controllers\User\UserHomeController;
use App\Http\Controllers\User\UserPanelController;
use App\Http\Middleware\NotSellerMiddleware;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->middleware(['auth', 'role:user'])->name('user.')->group(function () {
    Route::middleware([NotSellerMiddleware::class])->group(function () {
        Route::get('/home', [UserHomeController::class, 'index'])->name('userhome');
        Route::get('/notification', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notification.index');
        Route::get('/wishlist', [FavoriteController::class, 'index'])->name('wishlist');
        Route::get('/cart', [CartController::class, 'index'])->name('cart');
        Route::post('transaction/store', [PaymentTransactionController::class, 'store'])->name('transaction.store');
        Route::get('transaction/{reference}', [PaymentTransactionController::class, 'show'])->name('transaction.show');

        Route::controller(CheckoutController::class)->prefix('/checkout')->group(function () {
            Route::get('/', 'index')->name('checkout');
            Route::post('process', 'processCheckout')->name('checkout.process');
        });

        // Menu panel user (sidebar)
        Route::controller(UserPanelController::class)->group(function () {
            Route::get('profile', 'profile')->name('profile');
            Route::post('profile/{user}', 'profileUpdate')->name('profile.update');
            Route::get('location', 'location')->name('location');
            Route::get('order', 'order')->name('order');
            Route::post('order/{transactionOrder}', 'orderUpdate')->name('order.update');
            Route::get('history', 'history')->name('history.index');
            Route::post('ulasan', 'ulasan')->name('ulasan');
            Route::get('update-password', 'passwordIndex')->name('update-password.index');
            Route::post('update-password', 'passwordUpdate')->name('update-password.update');
        });

        // Address Management Routes
        Route::post('address', [UserAddressController::class, 'store'])->name('address.store');
        Route::put('address/{address}', [UserAddressController::class, 'update'])->name('address.edit');
        Route::put('address/{address}/main', [UserAddressController::class, 'main'])->name('address.main');
        Route::delete('address/{address}', [UserAddressController::class, 'destroy'])->name('address.destroy');
    });
});