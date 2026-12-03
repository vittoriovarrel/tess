<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;

// Halaman utama
Route::get('/', function () {
    return redirect('/login');
});

// Halaman Login
Route::get('/login', function () {
    return view('login');
})->middleware('guest');

// Proses Login
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('guest');

// Dashboard (hanya untuk pengguna yang sudah login)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth');
