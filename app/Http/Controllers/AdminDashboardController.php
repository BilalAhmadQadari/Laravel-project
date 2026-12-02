<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalProducts   = Product::count();
        $totalCategories = Category::count();
        $totalOrders     = Order::count();
        $totalCustomers  = User::where('is_admin', false)->count();
        $pendingOrders   = Order::where('status', 'pending')->count();
        $recentOrders    = Order::with('user', 'product')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'totalCustomers',
            'pendingOrders',
            'recentOrders'
        ));
    }
}