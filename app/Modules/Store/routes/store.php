<?php

use App\Modules\Store\Http\Controllers\StoreProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('stores', [StoreProfileController::class, 'showStore'])->name('store');

    Route::prefix('@{store:username}')->controller(StoreProfileController::class)->group(function () {
        Route::get('/', 'index')->name('store.profile');
        Route::get('products', 'products')->name('store.products');
        Route::get('{product:slug}', 'productDetail')->name('store.product.detail');
    });
});
