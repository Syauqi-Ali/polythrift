<?php

use App\Http\Middleware\NotSellerMiddleware;
use App\Modules\Orders\Http\Controllers\CheckoutController;
use App\Modules\Orders\Http\Controllers\UserAddressController;

Route::middleware("web")->group(function () {
    Route::prefix("user")->middleware(["auth", "role:user"])->name("user.")->group(function () {
        Route::middleware([NotSellerMiddleware::class])->group(function () {
            Route::controller(CheckoutController::class)->prefix("/checkout")->group(function () {
                Route::get("/", "index")->name("checkout");
                Route::post("process", "processCheckout")->name("checkout.process");
            });
            Route::prefix("address")->controller(UserAddressController::class)->group(function () {
                Route::post("store/{user}", "store")->name("address.store");
                Route::put("edit/{user}/{address}", "edit")->name("address.edit");
                Route::delete("destroy/{address}", "destroy")->name("address.destroy");
                Route::put("main/{user}/{address}", "main")->name("address.main");
            });
        });
    });
});
