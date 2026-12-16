<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Shows the page
Route::get('/login', [LoginController::class, 'create'])
    ->middleware('guest')
    ->name('login');

// Checks the password
Route::post('/login', [LoginController::class, 'store'])
    ->middleware('guest');

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
