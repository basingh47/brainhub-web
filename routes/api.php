<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DayCountController;
use App\Http\Controllers\Api\HabitController;
use App\Http\Controllers\Api\HabitTickController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

// 5 tries per minute
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Token needed
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('tasks', TaskController::class)->except('show')->names('api.tasks');
    Route::apiResource('day-counts', DayCountController::class)->except('show')->names('api.day-counts');
    Route::get('/habits/sheet', [HabitController::class, 'sheet']);
    Route::put('/habits/order', [HabitController::class, 'order']); // before the resource: "order" is not an id
    Route::apiResource('habits', HabitController::class)->except('show')->names('api.habits');
    Route::put('/habits/{habit}/ticks/{date}', [HabitTickController::class, 'store']);
    Route::delete('/habits/{habit}/ticks/{date}', [HabitTickController::class, 'destroy']);
});
