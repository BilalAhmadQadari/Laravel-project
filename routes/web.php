<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;

// Controllers
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PurchasesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;

// ==========================================
// Public Pages
// ==========================================

// Homepage
Route::get('/', function () {
    $products = Product::latest()->take(8)->get();

    return view('index', compact('products'));
})->name('home');

// Static Pages
Route::view('/about', 'about');
Route::view('/product', 'product');
Route::view('/welcome', 'welcome');


// ==========================================
// Dashboard
// ==========================================

Route::get('/dashboard', function () {
    return redirect()->route('products.index');
})->middleware('auth')->name('dashboard');


// ==========================================
// Shop
// ==========================================

Route::get('/shop', [ShopController::class, 'index'])
    ->name('shop.index');


// ==========================================
// Categories
// ==========================================

Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::post('/categories', [CategoryController::class, 'store'])
    ->name('categories.store');

Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
    ->name('categories.destroy');


// ==========================================
// Products
// ==========================================

Route::resource('products', ProductController::class);


// ==========================================
// Users
// ==========================================

Route::resource('users', UserController::class);


// ==========================================
// Comments
// ==========================================

Route::resource('comments', CommentController::class);


// ==========================================
// Purchases
// ==========================================

Route::resource('purchases', PurchasesController::class);


// ==========================================
// Authentication (Laravel Breeze)
// ==========================================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


// Route::middleware('auth')->group(function () {
//     Route::get('/orders/create/{product}', [OrderController::class, 'create'])
//         ->name('orders.create');

// });



// Orders
Route::middleware('auth')->group(function () {

    Route::get('/orders/create/{product}',
        [OrderController::class, 'create'])
        ->name('orders.create');

    Route::post('/orders',
        [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders/{id}/success',
        [OrderController::class, 'success'])
        ->name('orders.success');

});

require __DIR__.'/auth.php';
