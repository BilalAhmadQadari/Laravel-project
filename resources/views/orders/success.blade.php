
@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card shadow-sm border-0 text-center">

                <div class="card-body p-5">

                    <div class="mb-3">
                        <i class="bi bi-check-circle-fill text-success"
                           style="font-size: 65px;"></i>
                    </div>

                    <h2 class="text-success mb-3">
                        Order Placed Successfully!
                    </h2>

                    <p class="text-muted">
                        Thank you! Your order has been received.
                    </p>

                    <hr>

                    <div class="text-start">

                        <h5 class="mb-3">Order Details</h5>

                        <p>
                            <strong>Order ID:</strong>
                            #{{ $order->id }}
                        </p>

                        <p>
                            <strong>Customer:</strong>
                            {{ $order->customer_name }}
                        </p>

                        <p>
                            <strong>Product:</strong>
                            {{ $order->product->name }}
                        </p>

                        <p>
                            <strong>Quantity:</strong>
                            {{ $order->quantity }}
                        </p>

                        <p>
                            <strong>Total:</strong>
                            {{ $order->price * $order->quantity }}
                        </p>

                        <p>
                            <strong>Status:</strong>
                            <span class="badge bg-warning text-dark">
                                {{ ucfirst($order->status) }}
                            </span>
                        </p>

                    </div>

                    <hr>

                    <a href="{{ route('shop.index') }}"
                       class="btn btn-primary w-100">
                        Continue Shopping
                    </a>

                </div>

            </div>

        </div>
    </div>

</div>

@endsection
