<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Display checkout form
    public function create(Product $product)
    {
        return view('orders.create', compact('product'));
    }

    // Store a new order
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        $order = Order::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'customer_name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'price' => $product->price,
            'quantity' => $validated['quantity'],
            'status' => 'pending',
        ]);

        return redirect()->route('orders.success', $order->id);
    }

    // Display order success page
    public function success($id)
    {
        $order = Order::findOrFail($id);

        if (
            !Auth::user()->isAdmin() &&
            (int) $order->user_id !== (int) Auth::id()
        ) {
            abort(403, 'You are not authorized to view this order.');
        }

        return view('orders.success', compact('order'));
    }

    // Display logged-in customer's orders
    public function myOrders()
    {
        $orders = Order::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.my-orders', compact('orders'));
    }

    // Display all orders for admin (with search, filter & stats)
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $orders = Order::with(['user', 'product'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id', $search)
                      ->orWhere('customer_name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Global stats (independent of pagination/filters)
        $stats = [
            'total'     => Order::count(),
            'pending'   => Order::where('status', 'pending')->count(),
            'approved'  => Order::where('status', 'approved')->count(),
            'completed' => Order::where('status', 'completed')->count(),
        ];

        return view('orders.index', compact('orders', 'stats'));
    }

    // Update order status
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,completed,cancelled',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order status updated successfully.');
    }
}