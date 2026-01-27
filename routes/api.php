<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\StockMovementApiController;

// Login com rate limit (5 tentativas por minuto)
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    // Produtos
    Route::get('/products', [ProductApiController::class, 'index']);
    Route::get('/products/{product}', [ProductApiController::class, 'show']);

    // Movimentos de stock
    Route::post('/stock-movements', [StockMovementApiController::class, 'store']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
});
