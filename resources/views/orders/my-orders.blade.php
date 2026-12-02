
@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="mb-4">My Orders</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">

            <thead class="table-dark">
                <tr>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>

                        <td>{{ $order->product?->name ?? 'Product deleted' }}</td>

                        <td>{{ number_format($order->price, 2) }}</td>

                        <td>{{ $order->quantity }}</td>

                        <td>
                            {{ number_format($order->price * $order->quantity, 2) }}
                        </td>

                        <td>{{ ucfirst($order->status) }}</td>

                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            You have not placed any orders yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{ $orders->links() }}

</div>

@endsection
