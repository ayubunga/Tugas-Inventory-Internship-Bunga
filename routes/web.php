<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

Route::get('/register', function () { 
    return view('auth.register'); 
})->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', function () { 
    return view('auth.login'); 
})->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/profile', [AuthController::class, 'profile'])
    ->name('profile')
    ->middleware('auth');

Route::get('/', function () {
    return redirect()->route('login.form');
});

Route::middleware('auth')->group(function () {
    Route::resource('category', CategoryController::class);
    Route::resource('products', ProductController::class);
});



