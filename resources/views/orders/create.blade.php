
@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white p-3">
                    <h4 class="mb-0">Checkout</h4>
                </div>

                <div class="card-body p-4">

                    <h5 class="mb-3">Product Information</h5>

                    <div class="bg-light p-3 rounded mb-4">
                        <h6>{{ $product->name }}</h6>
                        <p class="mb-0">
                            Price: {{ $product->price }}
                        </p>
                    </div>

                    <h5 class="mb-3">Customer Information</h5>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('orders.store') }}"
                          method="POST">
                        @csrf

                        <input type="hidden" name="product_id"
                               value="{{ $product->id }}">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text"
                                   name="customer_name"
                                   class="form-control"
                                   value="{{ old('customer_name', Auth::user()->name) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   value="{{ old('phone') }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address"
                                      class="form-control"
                                      rows="3"
                                      required>{{ old('address') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Quantity</label>
                            <input type="number"
                                   name="quantity"
                                   class="form-control"
                                   value="{{ old('quantity', 1) }}"
                                   min="1" required>
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100 py-2">
                            Confirm Order
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection
