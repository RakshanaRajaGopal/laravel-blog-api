<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlogController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/blogs', [BlogController::class, 'index']);
Route::get('/users/{id}/blogs', [BlogController::class, 'userBlogs']);
Route::middleware('auth:api')->group(function () {
    Route::post('/blogs', [BlogController::class, 'store']);
    Route::delete('/blogs/{id}', [BlogController::class, 'destroy']);
    Route::put('/blogs/{id}', [BlogController::class, 'update']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
