<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $featuredProducts = \App\Models\Product::where('featured', true)
        ->where('status', true)
        ->with(['category', 'images'])
        ->orderBy('created_at', 'desc')
        ->limit(8)
        ->get();
    
    $categories = \App\Models\Category::where('status', true)
        ->whereNull('parent_id')
        ->with('children')
        ->orderBy('sort_order')
        ->limit(6)
        ->get();
    
    return view('welcome', compact('featuredProducts', 'categories'));
});

Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);
Route::post('products/{product}/images/{image}/set-primary', [ProductController::class, 'setPrimaryImage'])
    ->name('products.images.set-primary');
Route::delete('products/images/{image}', [ProductController::class, 'deleteImage'])
    ->name('products.images.delete');

Route::get('cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('cart/{product}', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::put('cart/{cart}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('cart/{cart}', [App\Http\Controllers\CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('cart', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});
