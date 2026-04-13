<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->put('/me/password', [AuthController::class, 'updatePassword']);
Route::middleware('auth:sanctum')->delete('/me', [AuthController::class, 'deleteAccount']);