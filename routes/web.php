<?php

use App\Http\Controllers\ProductController;
// import ProductController
Route::resource('products', ProductController::class);

Route::get('/', function () {
    return view('welcome');
});
