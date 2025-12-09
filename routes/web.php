<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryProductController;


Route::get('/', function () {
    return redirect()->route('login');
});
// Route untuk autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Group route yang butuh middleware role:admin
Route::middleware(['role:admin'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('categories.products', CategoryProductController::class)->only(['create', 'store']);
    Route::resource('products', ProductController::class)->except(['create', 'store']); 
});