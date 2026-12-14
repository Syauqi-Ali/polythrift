<?php

use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\Payment\TransactionController as PaymentTransactionController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\UserAddressController;
use App\Http\Controllers\User\UserHomeController;
use App\Http\Middleware\NotSellerMiddleware;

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

        // Address Management Routes
        Route::post('address', [UserAddressController::class, 'store'])->name('address.store');
        Route::put('address/{address}', [UserAddressController::class, 'update'])->name('address.edit');
        Route::put('address/{address}/main', [UserAddressController::class, 'main'])->name('address.main');
        Route::delete('address/{address}', [UserAddressController::class, 'destroy'])->name('address.destroy');
    });
});
