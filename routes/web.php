<?php

use App\Http\Controllers\AuthController;

use Illuminate\Support\Facades\Route;

/*
Route::get('/', function () {
    return view('welcome');
});
*/

Route::get('/',   [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login',  [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Backend Routes
use App\Http\Controllers\Backend\Dashboard\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index']) ->name('dashboard');
