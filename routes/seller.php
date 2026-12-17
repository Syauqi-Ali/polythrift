<?php

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Seller\SellerPanelController;
use Illuminate\Support\Facades\Route;

Route::prefix('seller')
    ->middleware(['auth'])
    ->name('seller.')
    ->group(function () {
        Route::get('notification', [NotificationController::class, 'index'])->name('notification.index');

        Route::controller(SellerPanelController::class)->group(function () {
            Route::get('/', 'home')->name('home');
            Route::get('product', 'products')->name('product.index');
            Route::get('transaction', 'transactions')->name('transaction');
            Route::post('transaction/{transactionOrder}', 'updateDelivery')->name('transaction.update');
            Route::get('income', 'income')->name('income');
            Route::get('withdraw', 'withdraw')->name('withdraw.index');
            Route::get('profile', 'profile')->name('profile');
            Route::post('profile', 'profileUpdate')->name('profile.update');
        });
    });