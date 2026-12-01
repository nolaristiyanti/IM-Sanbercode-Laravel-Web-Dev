<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;

// Protected routes (Authenticated)
Route::middleware(['auth'])->group(function() {
    Route::get('/', [HomeController::class, 'home']);

    Route::get('/register', [FormController::class, 'register']);
    Route::post('/welcome', [DashboardController::class, 'welcome']);

    // Admin Only
    Route::middleware(['admin'])->group(function() {
        // categories
        // create data
        Route::get('/category/create', [CategoryController::class, 'create']);
        Route::post('/category', [CategoryController::class, 'store']);

        // get data
        Route::get('/category', [CategoryController::class, 'index']);
        Route::get('/category/{id}', [CategoryController::class, 'show']);

        // update data
        Route::get('/category/{id}/edit', [CategoryController::class, 'edit']);
        Route::put('/category/{id}', [CategoryController::class, 'update']);

        // delete data
        Route::delete('/category/{id}', [CategoryController::class, 'destroy']);
    });

    // game
    // create data
    Route::get('/game/create', [GameController::class, 'create']);
    Route::post('/game', [GameController::class, 'store']);

    // get data
    Route::get('/game', [GameController::class, 'index']);
    Route::get('/game/{id}', [GameController::class, 'show']);

    // update data
    Route::get('/game/{id}/edit', [GameController::class, 'edit']);
    Route::put('/game/{id}', [GameController::class, 'update']);

    // delete data
    Route::delete('/game/{id}', [GameController::class, 'destroy']);

    // products
    // crud products
    Route::resource('/product', ProductController::class);

    // profile
    Route::get('/profile', [ProfileController::class, 'getProfile']);
    Route::post('/profile', [ProfileController::class, 'store']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // transactions
    Route::get('/transaction', [TransactionController::class, 'index']);
    Route::get('/transaction/create', [TransactionController::class, 'create']);
    Route::post('/transaction', [TransactionController::class, 'store']);

    // auth
    // logout
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Public routes (Guest)
Route::middleware(['guest'])->group(function () {
    // auth
    // register
    Route::get('/register', [AuthController::class, 'formregister']);
    Route::post('/register', [AuthController::class, 'register']);

    // login
    Route::get('/login', [AuthController::class, 'formlogin']);
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});