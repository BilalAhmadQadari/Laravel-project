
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
use App\Http\Controllers\AdminDashboardController;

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
    return auth()->user()->isAdmin()
        ? redirect()->route('products.index')
        : redirect()->route('shop.index');
})->middleware('auth')->name('dashboard');

// ==========================================
// Shop
// ==========================================

Route::get('/shop', [ShopController::class, 'index'])
    ->name('shop.index');

// Public Product Details
Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');


// ==========================================
// Admin Management Routes
// ==========================================

Route::middleware(['auth', 'admin'])->group(function () {

    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');

    // Dashboard

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Products Management
    Route::resource('products', ProductController::class)
        ->except(['show']);


    // Users Management
    Route::resource('users', UserController::class);


    // Comments Management
    Route::resource('comments', CommentController::class);


    // Purchases Management
    Route::resource('purchases', PurchasesController::class);

        // Orders Management
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('admin.orders.index');

    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('admin.orders.updateStatus');

});


// ==========================================
// Profile Routes (Authenticated Users)
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/my-orders', [OrderController::class, 'myOrders'])
    ->name('orders.my');
});


// ==========================================
// Orders (Authenticated Users)
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/orders/create/{product}', [OrderController::class, 'create'])
        ->name('orders.create');

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders/{id}/success', [OrderController::class, 'success'])
        ->name('orders.success');

});
// ==========================================
// Admin Routes (auth + admin middleware)
// ==========================================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::get('/products/create', [ProductController::class, 'create'])
        ->name('products.create');

    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/customers', [UserController::class, 'index'])
        ->name('customers.index');
});


// ==========================================
// Authentication (Laravel Breeze)
// ==========================================

require __DIR__.'/auth.php';
