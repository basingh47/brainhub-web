<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DayCountController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\HabitTickController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// First page: the dashboard, which sends logged-out visitors to the login page
Route::redirect('/', '/dashboard');

// Logged-out visitors only
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Logged-in users only
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('tasks', TaskController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::resource('day-count', DayCountController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/habits/manage', [HabitController::class, 'manage'])->name('habits.manage');
    Route::put('/habits/order', [HabitController::class, 'order'])->name('habits.order'); // before the resource: "order" is not an id
    Route::resource('habits', HabitController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::put('/habits/{habit}/ticks/{date}', [HabitTickController::class, 'store'])->name('habits.ticks.store');
    Route::delete('/habits/{habit}/ticks/{date}', [HabitTickController::class, 'destroy'])->name('habits.ticks.destroy');
});
