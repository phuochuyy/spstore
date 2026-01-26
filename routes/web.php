<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class);
Route::post('products/{product}/images/{image}/set-primary', [ProductController::class, 'setPrimaryImage'])
    ->name('products.images.set-primary');
Route::delete('products/images/{image}', [ProductController::class, 'deleteImage'])
    ->name('products.images.delete');
