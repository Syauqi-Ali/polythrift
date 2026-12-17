<?php

use App\Http\Controllers\Payment\CallbackController;
use App\Http\Controllers\StoreProfileController;
use Illuminate\Support\Facades\Route;

include __DIR__.'/landing.php';
include __DIR__.'/admin.php';
include __DIR__.'/user.php';
include __DIR__.'/seller.php';

Route::post('/midtrans/notification', [CallbackController::class, 'handle'])->name('midtrans.notification');

// Store Profile Routes
Route::prefix('@{store:username}')->controller(StoreProfileController::class)->group(function () {
    Route::get('/', 'index')->name('store.profile');
    Route::get('products', 'products')->name('store.products');
    Route::get('{product:slug}', 'productDetail')->name('store.product.detail');
});

require __DIR__.'/settings.php';