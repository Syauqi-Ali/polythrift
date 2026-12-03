<?php

use App\Modules\Admin\Http\Controllers\Backoffice\AdminAboutUsController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminBrandController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminEventController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminFeeController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminIncomeController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminProductCategoryController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminProductController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminStoreController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminTransactionController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminUserController;
use App\Modules\Admin\Http\Controllers\Backoffice\AdminWithdrawController;

Route::middleware('web')->group(function () {
    Route::prefix('admin')->middleware(['auth', 'role:admin|Super Admin'])->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::resource('about', AdminAboutUsController::class);
        Route::resource('brand', AdminBrandController::class);
        Route::resource('product-category', AdminProductCategoryController::class);
        Route::resource('user', AdminUserController::class);
        Route::resource('event', AdminEventController::class);
        Route::resource('produk', AdminProductController::class);
        Route::resource('store', AdminStoreController::class);
        Route::resource('transaction', AdminTransactionController::class);
        Route::resource('income', AdminIncomeController::class);
        Route::resource('withdraw', AdminWithdrawController::class);
        Route::resource('adminfee', AdminFeeController::class);
    });
});
