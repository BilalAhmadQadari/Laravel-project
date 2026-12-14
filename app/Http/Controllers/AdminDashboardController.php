<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalProducts   = Product::count();
        $totalCategories = Category::count();
        $totalOrders     = Order::count();
        $totalCustomers  = User::where('is_admin', false)->count();
        $pendingOrders   = Order::where('status', 'pending')->count();

        // ---------- Sales per day (last 7 days) ----------
        $salesRaw = Order::select(
                DB::raw('DATE(created_at) as day'),
                DB::raw('SUM(price * quantity) as total')
            )
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        $salesLabels = [];
        $salesValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i)->toDateString();
            $salesLabels[] = now()->subDays($i)->format('M j');
            $salesValues[] = (float) ($salesRaw[$day] ?? 0);
        }

        // ---------- Sales per category ----------
        $categorySales = Category::leftJoin('products', 'products.category_id', '=', 'categories.id')
            ->leftJoin('orders', 'orders.product_id', '=', 'products.id')
            ->select('categories.name', DB::raw('COALESCE(SUM(orders.price * orders.quantity), 0) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        $categoryLabels = $categorySales->pluck('name');
        $categoryValues = $categorySales->pluck('total')->map(fn ($v) => (float) $v);

        // ---------- Orders table: search / filter / sort / paginate ----------
        $q        = trim((string) $request->input('q', ''));
        $status   = $request->input('status');
        $sort     = $request->input('sort', 'created_at');
        $dir      = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['id', 'customer_name', 'status', 'created_at'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
        }

        $ordersQuery = Order::with(['user', 'product'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('customer_name', 'like', "%{$q}%")
                        ->orWhere('id', 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
                });
            })
            ->when(in_array($status, ['pending', 'approved', 'completed', 'delivered', 'cancelled'], true),
                fn ($query) => $query->where('status', $status))
            ->orderBy($sort, $dir);

        $orders = $ordersQuery->paginate(10)->withQueryString();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'totalCustomers',
            'pendingOrders',
            'salesLabels',
            'salesValues',
            'categoryLabels',
            'categoryValues',
            'orders',
            'q',
            'status',
            'sort',
            'dir'
        ));
    }
}