<?php

use App\Http\Middleware\NotSellerMiddleware;
use App\Modules\Payments\Http\Controllers\CallbackController;
use App\Modules\Payments\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::post('/midtrans/notification', [CallbackController::class, 'handle'])->name('midtrans.notification');

    Route::prefix('user')->middleware(['auth', 'role:user'])->name('user.')->group(function () {
        Route::middleware([NotSellerMiddleware::class])->group(function () {
            Route::post('transaction/store', [TransactionController::class, 'store'])->name('transaction.store');
            Route::get('transaction/{reference}', [TransactionController::class, 'show'])->name('transaction.show');
        });
    });
});
