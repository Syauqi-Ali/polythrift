<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

// Route::middleware(['auth:sanctum,web', 'role:admin'])->group(function () {
//     Route::get('/products', [ProductController::class, 'index']);
// });


Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    });

    Route::middleware(['auth:sanctum,web', 'role:admin'])->group(function () {
        Route::resource('/brand', BrandController::class);
        Route::resource('/event', EventController::class);
        Route::apiresource('/user', UserController::class);
        Route::resource('/product', ProductController::class);
    });
});