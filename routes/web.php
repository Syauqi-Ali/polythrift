<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Payment\CallbackController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PayoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\SellerDashboardController;
use App\Http\Controllers\StoreProfileController;
use App\Http\Controllers\StoreRegistrationController;
use Illuminate\Support\Facades\Route;
use App\App\Http\Controllers\User\CartController;

include __DIR__.'/landing.php';
include __DIR__.'/admin.php';
include __DIR__.'/user.php';

Route::post('/midtrans/notification', [CallbackController::class, 'handle'])->name('midtrans.notification');

// Store Profile Routes
Route::prefix('@{store:username}')->controller(StoreProfileController::class)->group(function () {
    Route::get('/', 'index')->name('store.profile');
    Route::get('products', 'products')->name('store.products');
    Route::get('{product:slug}', 'productDetail')->name('store.product.detail');
});

require __DIR__.'/settings.php';
