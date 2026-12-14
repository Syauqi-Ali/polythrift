<?php

use App\Http\Controllers\User\CartController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\StoreProfileController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\RedirectUserController;

Route::get('stores', [StoreProfileController::class, 'showStore'])->name('store');

Route::get('/', [LandingPageController::class, 'index']);
// Route::get('/home', RedirectUserController::class)->name('home');
Route::get('brand', [LandingPageController::class, 'brand']);
// Route::view('detail', 'landing.detail');
Route::get('about-us', [LandingPageController::class, 'aboutUs']);
// Route::view('news', 'landing.detailNews');
// Route::view('/regstrasi', 'afterregister');

Route::prefix('product')->group(function () {
    Route::get('/', [LandingPageController::class, 'productSearch'])->name('searchProduct');
    Route::get('regular', [LandingPageController::class, 'productRegular']);
    Route::middleware(['role:user'])->group(function () {
        Route::post('storecart/{product}', [CartController::class, 'storecart'])->name('storecart');
        Route::post('storesproduct/{product}', [FavoriteController::class, 'storesproduct'])->name('storesproduct');
        Route::delete('deletecart/{cart}', [CartController::class, 'deletecart'])->name('deletecart');
    });
});

//wishlist product
// Route::delete('/destroyProduct/{destroy}', [FavoriteController::class, 'destroyProduct'])->name('destroyProduct.destroy');
