<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('v1')->group(function() {
    Route::prefix('auth')->controller(AuthController::class)->group(function() {
        Route::post('register', 'Register');
        Route::post('login', 'Login');
        Route::middleware('auth:sanctum')->post('logout',  'Logout');
    });

    Route::middleware('auth:sanctum')->prefix('books')->group(function() {
        Route::get('all', [BookController::class, 'getAllBook']);
        Route::get('{slug}', [BookController::class, 'getBook']);
        Route::middleware('role:admin')->group(function() {
            Route::post('add', [BookController::class, 'addBook']);
            Route::put('{id}', [BookController::class, 'editBook']);
            Route::delete('{id}', [BookController::class, 'deleteBook']);
        });
    });
});
