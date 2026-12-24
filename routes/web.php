<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PurchasesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\OrderReportController;

// ==========================================
// Public Pages
// ==========================================

Route::get('/', function () {
    $products = Product::latest()->take(8)->get();
    return view('index', compact('products'));
})->name('home');

Route::view('/about', 'about');
Route::view('/product', 'product');
Route::view('/welcome', 'welcome');

// ==========================================
// Dashboard
// ==========================================

Route::get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('shop.index');
})->middleware('auth')->name('dashboard');

// ==========================================
// Shop
// ==========================================

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');
// ==========================================
// Admin Routes
// ==========================================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

 

    // Categories Management
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');

    Route::put('/categories/{category}', [CategoryController::class, 'update'])
        ->name('categories.update');

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');
    // Products Management
    Route::resource('products', ProductController::class)
    ->except(['show']);
    // Users
    Route::resource('users', UserController::class);

    // Comments
    Route::resource('comments', CommentController::class);

    // Purchases
    Route::resource('purchases', PurchasesController::class);

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    
    //users

    Route::patch('/users/{user}/make-admin', [UserController::class, 'makeAdmin'])
    ->name('users.makeAdmin');

    Route::patch('/users/{user}/revoke-admin', [UserController::class, 'revokeAdmin'])
        ->name('users.revokeAdmin');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy');

    // reports
    Route::get('/reports/orders', [OrderReportController::class, 'index'])
    ->name('reports.orders');

    Route::get('/reports/orders/pdf', [OrderReportController::class, 'generate'])   
    ->name('reports.orders.generate');

    // Customers
    Route::get('/customers', [UserController::class, 'index'])->name('customers.index');
});

// ==========================================
// Profile
// ==========================================

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my');
    Route::get('/ai-assistant', [AiAssistantController::class, 'index'])->name('groq.index');
    Route::post('/ai-assistant/ask', [AiAssistantController::class, 'ask'])->name('groq.ask');


});

// ==========================================
// Orders (Auth)
// ==========================================

Route::middleware('auth')->group(function () {
    Route::get('/orders/create/{product}', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}/success', [OrderController::class, 'success'])->name('orders.success');
});

require __DIR__.'/auth.php';