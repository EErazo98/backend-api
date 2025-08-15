<?php

use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/validateUser', [AuthController::class, 'validateUser']);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth:sanctum')->prefix('project')->group(function () {
    Route::post('/storeTask', [TaskController::class, 'storeTask']);
    Route::get('/getTask', [TaskController::class, 'getTask']);
});
