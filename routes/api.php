<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('v1')->group(function() {
    Route::prefix('auth')->group(function() {
        Route::post('register', [AuthController::class, 'Register']);
        Route::post('login', [AuthController::class, 'Login']);
        Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'Logout']);
    });

    Route::prefix('books')->group(function() {
        Route::get('all', [BookController::class, 'getAllBook']);
        Route::get('{slug}', [BookController::class, 'getBook']);
        Route::post('add', [BookController::class, 'addBook']);
        Route::post('edit/{id}', [BookController::class, 'editBook']);
    });
});
