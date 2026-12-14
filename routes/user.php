<?php

use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\Payment\TransactionController as PaymentTransactionController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\User\DashboardUserController;
use App\Http\Controllers\User\DetailProductController;
use App\Http\Controllers\User\HistoryController;
use App\Http\Controllers\User\OpenShopController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\StoreProfileController;
use App\Http\Controllers\User\TransactionController;
use App\Http\Controllers\User\UserAddressController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\UserUpdatePasswordController;
use App\Http\Middleware\NotSellerMiddleware;

Route::prefix('user')->middleware(['auth', 'role:user'])->name('user.')->group(function () {
    Route::middleware([NotSellerMiddleware::class])->group(function () {
        Route::get('/home', [UserHomeController::class, 'index'])->name('userhome');
        Route::get('/notification', [NotificationController::class, 'index'])->name('notification.index');
        Route::get('/wishlist', [FavoriteController::class, 'index'])->name('wishlist');
        Route::get('/cart', [CartController::class, 'index'])->name('cart');
        Route::post('transaction/store', [PaymentTransactionController::class, 'store'])->name('transaction.store');
        Route::get('transaction/{reference}', [PaymentTransactionController::class, 'show'])->name('transaction.show');
        // Route::get('/', [DashboardUserController::class, 'dashboard'])->name('userhome');

        Route::controller(CheckoutController::class)->prefix('/checkout')->group(function () {
            Route::get('/', 'index')->name('checkout');
            Route::post('process', 'processCheckout')->name('checkout.process');
        });

        // Route::post('ulasan', [HistoryController::class, 'store'])->name('ulasan');
        // Route::post('address/{id}', [UserAddressController::class, 'store'])->name('address.store');
        // Route::put('edit/address/{user}/{address}', [UserAddressController::class, 'update'])->name('address.edit');
        // Route::put('main/address/{address}', [UserAddressController::class, 'main'])->name('address.main');
        // Route::delete('delete/address/{address}', [UserAddressController::class, 'destroy'])->name('address.destroy');
        // # Soft delete Address
        // Route::get('/address/restore/{id}', [UserAddressController::class, 'restore'])->name('address.restore');
        // Route::get('/address/delete/{id}', [UserAddressController::class, 'delete'])->name('address.delete');
        // Route::view('detail', 'user.detail')->name('detail');
        // Route::get('profile', [UserController::class, 'show'])->name('profile');
        // Route::post('profile/{id}', [UserController::class, 'update'])->name('profile.update');
        // Route::get('order', [OrderController::class, 'index'])->name('order');
        // Route::post('orderupdate/{transaction}', [OrderController::class, 'updateOrder'])->name('order.update');
        // Route::get('cart', [CartController::class, 'index'])->name('cart');

        // Route::get('shop', [DetailProductController::class, 'showProduct'])->name('shop');
        // Route::get('store', [StoreProfileController::class, 'showStore'])->name('store');
        // // Route::get('detailproduct', [DetailProductController::class, 'showDetail']);
        // Route::resource('history', HistoryController::class);
        // Route::resource('update-password', UserUpdatePasswordController::class);
        // Route::get('wishlist', [LandingPageController::class, 'wishlist'])->name('wishlist');
        // Route::get('location', [UserAddressController::class, 'index'])->name('location');

        // # Payment Routes
        // Route::prefix('payment')->group(function () {
        //   Route::post('transaction/store', [TransactionController::class, 'store'])->name('transaction.store');
        //   Route::post('transaction/store/lelang', [TransactionController::class, 'storeLelang'])->name('transaction.store.lelang');
        //   Route::get('transaction/{reference}', [TransactionController::class, 'show'])->name('transaction.show');
        // });
    });

    // Route::get('open-shop', [OpenShopController::class, 'index'])->name('register-seller');
    // Route::post('open-shop', [OpenShopController::class, 'register'])->name('register-seller.submit');
    // Route::get('verify-store/{token:verification_code}', [OpenShopController::class, 'verifyStore'])->name('verify.store');
});
