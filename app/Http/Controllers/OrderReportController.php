<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderReportController extends Controller
{
    // Display the report filter page
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.reports.index', compact('categories'));
    }

    // Generate the filtered PDF report
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $query = Order::with('product.category')
            ->whereDate('created_at', '>=', $validated['from'])
            ->whereDate('created_at', '<=', $validated['to']);

        if (!empty($validated['category_id'])) {
            $query->whereHas('product', function ($q) use ($validated) {
                $q->where('category_id', $validated['category_id']);
            });
        }

        $orders = $query->latest()->get();

        // Overall statistics
        $stats = [
            'total' => $orders->count(),
            'pending' => $orders->where('status', 'pending')->count(),
            'approved' => $orders->where('status', 'approved')->count(),
            'completed' => $orders->where('status', 'completed')->count(),
            'cancelled' => $orders->where('status', 'cancelled')->count(),
        ];

        // Category-based statistics
        $categoryReports = $orders->groupBy(function ($order) {
            return $order->product?->category?->name ?? 'Uncategorized';
        })->map(function ($categoryOrders, $categoryName) {

            return [
                'category' => $categoryName,
                'total' => $categoryOrders->count(),
                'pending' => $categoryOrders->where('status', 'pending')->count(),
                'approved' => $categoryOrders->where('status', 'approved')->count(),
                'completed' => $categoryOrders->where('status', 'completed')->count(),
                'cancelled' => $categoryOrders->where('status', 'cancelled')->count(),

                'sales' => $categoryOrders
                    ->where('status', 'completed')
                    ->sum(fn($order) => $order->price * $order->quantity),
            ];
        })->values();

        // Actual completed sales
        $sales = $orders->where('status', 'completed')
            ->sum(fn($order) => $order->price * $order->quantity);

        $pdf = Pdf::loadView('admin.reports.orders', [
            'stats' => $stats,
            'sales' => $sales,
            'orders' => $orders,
            'categoryReports' => $categoryReports,
            'from' => $validated['from'],
            'to' => $validated['to'],
        ]);

        return $pdf->download('orders-report.pdf');
    }
}
