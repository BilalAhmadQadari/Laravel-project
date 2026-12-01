<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function create(Product $product)
    {
        return view('orders.create', compact('product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail(
            $validated['product_id']
        );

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

        return redirect()->route(
            'orders.success',
            $order->id
        );
    }

    public function success($id)
    {
        $order = Order::where('user_id', Auth::id())
                      ->findOrFail($id);

        return view('orders.success', compact('order'));
    }
}
