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
})->name('home');

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::resource('categories', CategoryController::class)->only(['index', 'show']);
Route::resource('products', ProductController::class)->only(['index', 'show']);

// Cart (public, uses session for guests)
Route::get('cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('cart/{product}', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::put('cart/{cart}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('cart/{cart}', [App\Http\Controllers\CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('cart', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Profile
    Route::get('profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::get('profile/password', [App\Http\Controllers\ProfileController::class, 'editPassword'])->name('profile.password');
    Route::put('profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Addresses
    Route::get('addresses', [App\Http\Controllers\AddressController::class, 'index'])->name('addresses.index');
    Route::get('addresses/create', [App\Http\Controllers\AddressController::class, 'create'])->name('addresses.create');
    Route::post('addresses', [App\Http\Controllers\AddressController::class, 'store'])->name('addresses.store');
    Route::get('addresses/{address}/edit', [App\Http\Controllers\AddressController::class, 'edit'])->name('addresses.edit');
    Route::put('addresses/{address}', [App\Http\Controllers\AddressController::class, 'update'])->name('addresses.update');
    Route::delete('addresses/{address}', [App\Http\Controllers\AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::patch('addresses/{address}/default', [App\Http\Controllers\AddressController::class, 'setDefault'])->name('addresses.set-default');

    // Checkout (auth required)
    Route::get('checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('checkout', [App\Http\Controllers\CheckoutController::class, 'store'])->name('checkout.store');

    // Orders (user)
    Route::get('orders', [App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/cancel', [App\Http\Controllers\OrderController::class, 'cancel'])->name('orders.cancel');
});

/*
|--------------------------------------------------------------------------
| Staff Routes (Staff, Manager, Admin)
|--------------------------------------------------------------------------
| - View reports
| - Process orders
| - Manage inventory
*/
Route::middleware('staff')->prefix('staff')->name('staff.')->group(function () {
    Route::get('/', function () {
        return view('staff.dashboard');
    })->name('dashboard');
    
    // Inventory management - update stock
    Route::get('inventory', [ProductController::class, 'inventory'])->name('inventory');
    Route::put('inventory/{product}', [ProductController::class, 'updateStock'])->name('inventory.update');

    // Orders (staff/manager: list all, update status)
    Route::get('orders', [App\Http\Controllers\OrderController::class, 'list'])->name('orders.index');
    Route::patch('orders/{order}/status', [App\Http\Controllers\OrderController::class, 'updateStatus'])->name('orders.update-status');
});

/*
|--------------------------------------------------------------------------
| Manager Routes (Manager, Admin)
|--------------------------------------------------------------------------
| - CRUD Products
| - CRUD Categories
| - Manage Orders
| - Manage Coupons
| - Manage Shipping Methods
*/
Route::middleware('manager')->group(function () {
    // Products CRUD
    Route::resource('products', ProductController::class)->except(['index', 'show']);
    Route::post('products/{product}/images/{image}/set-primary', [ProductController::class, 'setPrimaryImage'])
        ->name('products.images.set-primary');
    Route::delete('products/images/{image}', [ProductController::class, 'deleteImage'])
        ->name('products.images.delete');
    
    // Categories CRUD
    Route::resource('categories', CategoryController::class)->except(['index', 'show']);
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Admin only)
|--------------------------------------------------------------------------
| - Manage Users
| - System Settings
*/
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // User management routes (to be implemented)
    // Route::resource('users', UserController::class);
});
