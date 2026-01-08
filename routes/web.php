<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Website (Public)
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return view('home');
})->name('index');   // 👈 مهم جدًا

// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

// Register
Route::get('/register', function () {
    return view('register');
})->name('register');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');
