<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;

// Halaman utama (welcome)
Route::get('/', function () {
    return view('welcome');
});

// Route untuk menampilkan form register
Route::get('/register', [RegisterController::class, 'index'])->name('register.index');

// Route untuk menyimpan data register
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Route login
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'check_login'])->name('login.check_login');

// Group route yang hanya bisa diakses user yang sudah login
Route::middleware(['auth'])->group(function () {
    // Route dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Route logout
    Route::get('/logout', [DashboardController::class, 'logout'])->name('dashboard.logout');
});
