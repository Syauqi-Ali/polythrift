<?php

use App\Http\Controllers\Admin\{
  AdminController,
  AdminAboutUsController,
  AdminBrandController,
  AdminProductCategoryController,
  AdminUserController,
  AdminEventController,
  AdminStoreController,
  AdminProductController,
  AdminTransactionController,
  AdminIncomeController,
  AdminWithdrawController,
  AdminFeeController,
};

Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
  Route::get('/', [AdminController::class, 'index'])->name('index');
  Route::resource('about', AdminAboutUsController::class);
  Route::resource('brand', AdminBrandController::class);
  Route::resource('product-category', AdminProductCategoryController::class);
  Route::resource('user', AdminUserController::class);
  Route::resource('event', AdminEventController::class);
  Route::get('produk', [AdminProductController::class, 'index'])->name('produk.index');
  Route::put('produk/{produk}', [AdminProductController::class, 'update'])->name('produk.update');
  Route::get('store', [AdminStoreController::class, 'index'])->name('store.index');
  Route::put('store/{store}', [AdminStoreController::class, 'update'])->name('store.update');
  Route::resource('transaction', AdminTransactionController::class);
  Route::resource('income', AdminIncomeController::class);
  Route::resource('withdraw', AdminWithdrawController::class);
  Route::resource('adminfee', AdminFeeController::class);
});
