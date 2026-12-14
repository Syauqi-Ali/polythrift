<?php

use App\Modules\Store\Http\Controllers\StoreProfileController;
use App\Modules\Store\Http\Controllers\StoreDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('toko/dashboard', [StoreDashboardController::class, 'index'])
        ->middleware(['auth', 'role:toko'])
        ->name('store.dashboard');

    Route::get('stores', [StoreProfileController::class, 'showStore'])->name('store');

    Route::prefix('@{store:username}')->controller(StoreProfileController::class)->group(function () {
        Route::get('/', 'index')->name('store.profile');
        Route::get('products', 'products')->name('store.products');
        Route::get('{product:slug}', 'productDetail')->name('store.product.detail');
    });
});
Route::post("product/storesproduct/{product}", [StoreProfileController::class, "storeProduct"])->name("storesproduct"); 
Route::post("product/storecart/{product}", [StoreProfileController::class, "storeCart"])->name("storecart");
