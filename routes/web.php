<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\DashboardController;

// TESTE PARA O GITHUB COM OS 2 PCS DE CASA

// Home (pode ficar pública ou proteger também)
Route::get('/', [DashboardController::class, 'index'])->name('home');

// Login/Logout (web) // Register
Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [WebAuthController::class, 'register']);

Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login']);
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

// Rotas protegidas (precisa estar autenticado)
Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);

    // Movimentos: pode ter index também, mas só se existir view/controller
    Route::resource('stock-movements', StockMovementController::class)
        ->only(['index', 'create', 'store']);
});
