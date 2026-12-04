<?php

use App\Modules\Catalog\Http\Controllers\LandingPageController;

Route::middleware('web')->group(function () {
    Route::get('/', [LandingPageController::class, 'index'])->name('home');
    Route::get('brand', [LandingPageController::class, 'brand']);
    Route::get('about-us', [LandingPageController::class, 'aboutUs']);

    Route::prefix('product')->group(function () {
        Route::get('/', [LandingPageController::class, 'productSearch'])->name('searchProduct');
        Route::get('regular', [LandingPageController::class, 'productRegular']);
    });
});
