<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BoardController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\BoardListController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', [AuthController::class, 'user']);

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/boards', [BoardController::class, 'index']);

    Route::post('/boards', [BoardController::class, 'store']);

    Route::delete('/boards/{board}', [BoardController::class, 'destroy']);

    Route::get('/boards/{board}', [BoardController::class, 'show']);

    Route::post('/tasks', [TaskController::class, 'store']);

    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);

    Route::post('/lists', [BoardListController::class, 'store']);

    Route::delete('/lists/{list}', [BoardListController::class, 'destroy']);
});