<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class OrderReportController extends Controller
{
    public function generate()
    {
        // 1. Calculate order statistics
        $stats = [
            'total'     => Order::count(),
            'pending'   => Order::where('status', 'pending')->count(),
            'approved'  => Order::where('status', 'approved')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        // 2. Calculate actual sales from completed orders
        $sales = Order::where('status', 'completed')
            ->sum(DB::raw('price * quantity'));

        // 3. Calculate potential sales from approved orders
        $approvedValue = Order::where('status', 'approved')
            ->sum(DB::raw('price * quantity'));

        // 4. Get all orders with product information
        $orders = Order::with('product')
            ->latest()
            ->get();

        // 5. Generate PDF
        $pdf = Pdf::loadView('admin.reports.orders', [
            'stats'         => $stats,
            'sales'         => $sales,
            'approvedValue' => $approvedValue,
            'orders'        => $orders,
            'reportDate'    => now()->format('Y-m-d H:i'),
        ]);

        // 6. Download PDF
        return $pdf->download('orders-report.pdf');
    }
}
