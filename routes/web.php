<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;

Route::get('/', function () {
    return view('pages.home');
});

Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);
Route::resource('stock-movements', StockMovementController::class)
    ->only(['index', 'create', 'store']);


