<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user',  [AuthController::class, 'getAuthUser']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/game', [GameController::class, 'startGame']);
    Route::post('/game/score/{id}', [GameController::class, 'saveScore']);
    Route::get('/game/get/{id}', [GameController::class, 'getScore']);
});

