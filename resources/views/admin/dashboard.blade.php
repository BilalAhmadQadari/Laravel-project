@extends('layouts.app')

@section('title', 'Admin Dashboard')


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@section('content')
<div class="admin-shell">

    {{-- ================= SIDEBAR ================= --}}
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar__brand">
            <span class="admin-sidebar__logo"><i class="fa-solid fa-bag-shopping"></i></span>
            <span class="admin-sidebar__name">ShopAdmin</span>
        </div>

        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}"
               class="admin-nav__item {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i><span>Dashboard</span>
            </a>
            @if (Route::has('admin.products.index'))
            <a href="{{ route('admin.products.index') }}"
               class="admin-nav__item {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">
                <i class="fa-solid fa-box"></i><span>Products</span>
            </a>
            @endif
            @if (Route::has('admin.categories.index'))
            <a href="{{ route('admin.categories.index') }}"
               class="admin-nav__item {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
                <i class="fa-solid fa-layer-group"></i><span>Categories</span>
            </a>
            @endif
            @if (Route::has('admin.orders.index'))
            <a href="{{ route('admin.orders.index') }}"
               class="admin-nav__item {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">
                <i class="fa-solid fa-receipt"></i><span>Orders</span>
            </a>
            @endif
            @if (Route::has('admin.customers.index'))
            <a href="{{ route('admin.customers.index') }}"
               class="admin-nav__item {{ request()->routeIs('admin.customers.*') ? 'is-active' : '' }}">
                <i class="fa-solid fa-users"></i><span>Customers</span>
            </a>
            @elseif (Route::has('admin.users.index'))
            <a href="{{ route('admin.users.index') }}"
               class="admin-nav__item {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                <i class="fa-solid fa-users"></i><span>Customers</span>
            </a>
            @endif
            @if (Route::has('admin.comments.index'))
            <a href="{{ route('admin.comments.index') }}"
               class="admin-nav__item {{ request()->routeIs('admin.comments.*') ? 'is-active' : '' }}">
                <i class="fa-solid fa-comments"></i><span>Comments</span>
            </a>
            @endif
            @if (Route::has('admin.purchases.index'))
            <a href="{{ route('admin.purchases.index') }}"
               class="admin-nav__item {{ request()->routeIs('admin.purchases.*') ? 'is-active' : '' }}">
                <i class="fa-solid fa-cart-shopping"></i><span>Purchases</span>
            </a>
            @endif

            <a href="{{ route('admin.reports.orders') }}" class="report-btn">
                📊 Generate Reports
            </a>
            @if (Route::has('admin.settings.index'))
            <a href="{{ route('admin.settings.index') }}"
               class="admin-nav__item {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                <i class="fa-solid fa-gear"></i><span>Settings</span>
            </a>
            @endif
        </nav>

        <div class="admin-sidebar__footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="admin-nav__item admin-nav__item--logout">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i><span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-sidebar-backdrop" id="sidebarBackdrop"></div>

    {{-- ================= MAIN ================= --}}
    <div class="admin-main">

        {{-- Topbar --}}
        <header class="admin-topbar">
            <button class="admin-topbar__burger" id="sidebarToggle" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="admin-topbar__titles">
                <h1 class="admin-topbar__title">Dashboard</h1>
                <nav class="admin-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                    <span>/</span>
                    <span class="is-current">Dashboard</span>
                </nav>
            </div>

            <div class="admin-topbar__search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" placeholder="Search dashboard…" aria-label="Search dashboard">
            </div>

            <div class="admin-topbar__user">
                <span class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <div class="admin-user-meta">
                    <span class="admin-user-meta__name">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <span class="admin-user-meta__role">Administrator</span>
                </div>
            </div>
        </header>

        {{-- Welcome --}}
        <section class="admin-welcome">
            <div>
                <h2>Welcome back, {{ auth()->user()->name ?? 'Admin' }}!</h2>
                <p>Here is what's happening with your store today.</p>
            </div>
            <div class="admin-welcome__date">
                <i class="fa-regular fa-calendar"></i>
                {{ now()->format('l, F j, Y') }}
            </div>
        </section>

        {{-- Stat cards --}}
        <section class="admin-stats">
            <article class="stat-card">
                <div class="stat-card__icon stat-card__icon--blue"><i class="fa-solid fa-box"></i></div>
                <div class="stat-card__body">
                    <span class="stat-card__label">Total Products</span>
                    <span class="stat-card__value">{{ number_format($totalProducts) }}</span>
                    <span class="stat-card__hint">Items in catalog</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-card__icon stat-card__icon--violet"><i class="fa-solid fa-layer-group"></i></div>
                <div class="stat-card__body">
                    <span class="stat-card__label">Total Categories</span>
                    <span class="stat-card__value">{{ number_format($totalCategories) }}</span>
                    <span class="stat-card__hint">Product groups</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-card__icon stat-card__icon--green"><i class="fa-solid fa-receipt"></i></div>
                <div class="stat-card__body">
                    <span class="stat-card__label">Total Orders</span>
                    <span class="stat-card__value">{{ number_format($totalOrders) }}</span>
                    <span class="stat-card__hint">All-time orders</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-card__icon stat-card__icon--cyan"><i class="fa-solid fa-users"></i></div>
                <div class="stat-card__body">
                    <span class="stat-card__label">Total Customers</span>
                    <span class="stat-card__value">{{ number_format($totalCustomers) }}</span>
                    <span class="stat-card__hint">Registered buyers</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-card__icon stat-card__icon--amber"><i class="fa-solid fa-clock"></i></div>
                <div class="stat-card__body">
                    <span class="stat-card__label">Pending Orders</span>
                    <span class="stat-card__value">{{ number_format($pendingOrders) }}</span>
                    <span class="stat-card__hint">Awaiting action</span>
                </div>
            </article>
        </section>


        
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .charts-container {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin: 25px 0;
    }

    .chart-card {
        background: white;
        padding: 22px;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.07);
        min-width: 0;
    }

    .chart-card h3 {
        margin-bottom: 20px;
        color: #1e293b;
    }

    .chart-wrapper {
        position: relative;
        height: 300px;
    }

    @media(max-width: 768px) {
        .charts-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="charts-container">

    <div class="chart-card">
        <h3>Completed Sales - Last 7 Days</h3>
        <div class="chart-wrapper">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <div class="chart-card">
        <h3>Completed Sales by Category</h3>
        <div class="chart-wrapper">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const salesLabels = @json($salesLabels);
    const salesValues = @json($salesValues);

    const categoryLabels = @json($categoryLabels);
    const categoryValues = @json($categoryValues);

    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded!');
        return;
    }

    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: salesLabels,
            datasets: [{
                label: 'Sales',
                data: salesValues,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,0.15)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: categoryLabels,
            datasets: [{
                label: 'Completed Sales',
                data: categoryValues,
                backgroundColor: '#16a34a'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

});
</script>



        {{-- Recent orders + quick actions --}}
        <section class="admin-grid">

            <div class="admin-card admin-card--table">
                <header class="admin-card__head">
                    <h3>Recent Orders</h3>
                    @if (Route::has('admin.orders.index'))
                        <a href="{{ route('admin.orders.index') }}" class="admin-link">View All Orders <i class="fa-solid fa-arrow-right"></i></a>
                    @endif
                </header>

                @if ($orders->isEmpty())
                    <div class="admin-empty">
                        <i class="fa-regular fa-folder-open"></i>
                        <p>No orders yet.</p>
                        <span>Orders will appear here as customers start purchasing.</span>
                    </div>
                @else
                    <div class="admin-table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td><span class="admin-order-id">#{{ $order->id }}</span></td>

                    {{-- Prefer stored customer_name; fall back to linked user --}}
                    <td>{{ $order->customer_name ?: ($order->user->name ?? 'Guest') }}</td>

                    {{-- Product name via belongsTo; graceful if product deleted --}}
                    <td>{{ $order->product->name ?? '—' }}</td>

                    {{-- Quantity --}}
                    <td>{{ $order->quantity ?? '—' }}</td>

                    {{-- Line total = price * quantity --}}
                    <td>
                        @if (!is_null($order->price) && !is_null($order->quantity))
                            ${{ number_format($order->price * $order->quantity, 2) }}
                        @elseif (!is_null($order->price))
                            ${{ number_format($order->price, 2) }}
                        @else
                            —
                        @endif
                    </td>

                    {{-- Status badge --}}
                    <td>
                        @php
                            $status = strtolower($order->status ?? 'unknown');
                            $badgeClass = match ($status) {
                                'pending'              => 'badge--pending',
                                'approved'             => 'badge--approved',
                                'completed', 'delivered' => 'badge--completed',
                                'cancelled'            => 'badge--cancelled',
                                default                => 'badge--unknown',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                    </td>

                    <td>{{ optional($order->created_at)->format('M j, Y') ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

                @endif
            </div>

            <div class="admin-card admin-card--actions">
                <header class="admin-card__head">
                    <h3>Quick Actions</h3>
                </header>
                <div class="admin-actions">
                    @if (Route::has('admin.products.create'))
                        <a href="{{ route('admin.products.create') }}" class="action-tile">
                            <i class="fa-solid fa-plus"></i><span>Add Product</span>
                        </a>
                    @endif
                    @if (Route::has('admin.products.index'))
                        <a href="{{ route('admin.products.index') }}" class="action-tile">
                            <i class="fa-solid fa-box"></i><span>Manage Products</span>
                        </a>
                    @endif
                    @if (Route::has('admin.categories.index'))
                        <a href="{{ route('admin.categories.index') }}" class="action-tile">
                            <i class="fa-solid fa-layer-group"></i><span>Manage Categories</span>
                        </a>
                    @endif
                    @if (Route::has('admin.orders.index'))
                        <a href="{{ route('admin.orders.index') }}" class="action-tile">
                            <i class="fa-solid fa-receipt"></i><span>View Orders</span>
                        </a>
                    @endif
                    @if (Route::has('admin.customers.index'))
                        <a href="{{ route('admin.customers.index') }}" class="action-tile">
                            <i class="fa-solid fa-users"></i><span>Manage Customers</span>
                        </a>
                    @elseif (Route::has('admin.users.index'))
                        <a href="{{ route('admin.users.index') }}" class="action-tile">
                            <i class="fa-solid fa-users"></i><span>Manage Customers</span>
                        </a>
                    @endif
                </div>
            </div>

        </section>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const sidebar  = document.getElementById('adminSidebar');
        const toggle   = document.getElementById('sidebarToggle');
        const backdrop = document.getElementById('sidebarBackdrop');
        if (!sidebar || !toggle) return;

        const close = () => { sidebar.classList.remove('is-open'); backdrop.classList.remove('is-visible'); };
        const open  = () => { sidebar.classList.add('is-open');    backdrop.classList.add('is-visible'); };

        toggle.addEventListener('click', () => sidebar.classList.contains('is-open') ? close() : open());
        backdrop.addEventListener('click', close);
        window.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
    })();
</script>
@endpush
@endsection