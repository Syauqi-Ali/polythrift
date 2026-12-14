<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum,web', 'role:admin'])->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
});
