@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/orders.css') }}">

<div class="orders-page">
    <div class="orders-page__inner">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="flash-alert flash-alert--success">
                <span>✓ {{ session('success') }}</span>
                <button type="button" class="flash-alert__close" onclick="this.parentElement.remove()">×</button>
            </div>
        @endif
        @if(session('error'))
            <div class="flash-alert flash-alert--error">
                <span>⚠ {{ session('error') }}</span>
                <button type="button" class="flash-alert__close" onclick="this.parentElement.remove()">×</button>
            </div>
        @endif

        {{-- Header --}}
        <div class="orders-header">
            <div>
                <h1>Order Management</h1>
                <p>View, track, and update all customer orders in one place.</p>
            </div>
            <div class="orders-header__chip">
                Total Orders: {{ number_format($stats['total'] ?? $orders->total()) }}
            </div>
        </div>

        {{-- Stats --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card__icon stat-card__icon--total">#</div>
                <div>
                    <p class="stat-card__label">Total Orders</p>
                    <p class="stat-card__value">{{ number_format($stats['total'] ?? $orders->total()) }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon stat-card__icon--pending">⏳</div>
                <div>
                    <p class="stat-card__label">Pending</p>
                    <p class="stat-card__value">{{ number_format($stats['pending'] ?? 0) }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon stat-card__icon--approved">✓</div>
                <div>
                    <p class="stat-card__label">Approved</p>
                    <p class="stat-card__value">{{ number_format($stats['approved'] ?? 0) }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon stat-card__icon--completed">★</div>
                <div>
                    <p class="stat-card__label">Completed</p>
                    <p class="stat-card__value">{{ number_format($stats['completed'] ?? 0) }}</p>
                </div>
            </div>
        </div>

        {{-- Orders --}}
        <div class="orders-card">
            <div class="orders-toolbar">
                <h2>All Orders</h2>

                <form action="{{ route('admin.orders.index') }}" method="GET" class="orders-toolbar__form">
                    <div class="toolbar-input">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Order ID, name or phone…">
                    </div>

                    <select name="status" class="toolbar-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="pending"   @selected(request('status') === 'pending')>Pending</option>
                        <option value="approved"  @selected(request('status') === 'approved')>Approved</option>
                        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                    </select>

                    <button type="submit" class="toolbar-btn">Filter</button>

                    @if(request('search') || request('status'))
                        <a href="{{ route('admin.orders.index') }}" class="toolbar-clear" title="Clear filters">×</a>
                    @endif
                </form>
            </div>

            @if(request('search') || request('status'))
                <div class="active-filters">
                    <span style="color:#64748b;">Active filters:</span>
                    @if(request('search'))
                        <span class="filter-pill">Search: "{{ request('search') }}"</span>
                    @endif
                    @if(request('status'))
                        <span class="filter-pill">Status: {{ ucfirst(request('status')) }}</span>
                    @endif
                </div>
            @endif

            @if($orders->count() > 0)
                <div class="orders-table-wrap">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Product</th>
                                <th>Unit Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                                <th>Address</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td><strong>#{{ $order->id }}</strong></td>

                                    <td>
                                        <p class="customer-name">{{ $order->customer_name }}</p>
                                        <p class="customer-email">{{ $order->user->email ?? '—' }}</p>
                                    </td>

                                    <td>{{ $order->phone }}</td>

                                    <td>
                                        <div class="product-cell">
                                            @if($order->product && $order->product->image)
                                                <img src="{{ asset('storage/' . $order->product->image) }}"
                                                     alt="{{ $order->product->name }}"
                                                     class="product-thumb">
                                            @else
                                                <div class="product-thumb product-thumb--placeholder">N/A</div>
                                            @endif
                                            <p class="product-name">{{ $order->product->name ?? 'Product deleted' }}</p>
                                        </div>
                                    </td>

                                    <td class="price-amount">${{ number_format($order->price, 2) }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td class="total-amount">${{ number_format($order->price * $order->quantity, 2) }}</td>
                                    <td class="address-cell">{{ $order->address }}</td>

                                    <td class="date-cell">
                                        {{ $order->created_at?->format('M d, Y') }}
                                        <small>{{ $order->created_at?->format('H:i') }}</small>
                                    </td>

                                    <td>
                                        <span class="badge-status badge-status--{{ $order->status }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        <form action="{{ route('admin.orders.updateStatus', $order->id) }}"
                                              method="POST" class="status-form">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status">
                                                <option value="pending"   @selected($order->status === 'pending')>Pending</option>
                                                <option value="approved"  @selected($order->status === 'approved')>Approved</option>
                                                <option value="completed" @selected($order->status === 'completed')>Completed</option>
                                                <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>
                                            </select>
                                            <button type="submit">Save</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="orders-pagination">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state__icon">📦</div>
                    <h3>{{ request('search') || request('status') ? 'No matching orders' : 'No orders yet' }}</h3>
                    <p>
                        @if(request('search') || request('status'))
                            Try adjusting your search or filter, or
                            <a href="{{ route('admin.orders.index') }}">clear all filters</a>.
                        @else
                            Orders placed by customers will appear here.
                        @endif
                    </p>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection