<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Route::get('/register', [\App\Http\Controllers\RegisterController::class, 'show'])->name('register.show');
Route::post('/register', [\App\Http\Controllers\RegisterController::class, 'register'])->name('register.perform');

Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login.show');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/search', [\App\Http\Controllers\AdminController::class, 'showSearch'])->name('admin.search.show');
    Route::get('/admin/search/results', [\App\Http\Controllers\AdminController::class, 'search'])->name('admin.search.perform');
    Route::get('/admin/users/{user}', [\App\Http\Controllers\AdminController::class, 'showUser'])->name('admin.users.show');
});
