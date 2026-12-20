
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Analytics Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }

        h1, h2 {
            text-align: center;
            color: #1e3a8a;
        }

        .period {
            text-align: center;
            margin-bottom: 25px;
            color: #475569;
        }

        .summary {
            width: 100%;
            margin-bottom: 25px;
        }

        .summary td {
            width: 33.33%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            text-align: center;
        }

        .number {
            font-size: 17px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th {
            background: #1e3a8a;
            color: white;
            padding: 9px;
        }

        td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: center;
        }

        .section {
            margin-top: 30px;
        }
    </style>
</head>

<body>

    <h1>Orders Analytics Report</h1>

    <p class="period">
        Reporting Period: {{ $from }} to {{ $to }}
    </p>

    <h2>Overall Order Statistics</h2>

    <table class="summary">
        <tr>
            <td>
                Total Orders
                <div class="number">{{ $stats['total'] }}</div>
            </td>
            <td>
                Pending
                <div class="number">{{ $stats['pending'] }}</div>
            </td>
            <td>
                Approved
                <div class="number">{{ $stats['approved'] }}</div>
            </td>
        </tr>

        <tr>
            <td>
                Completed
                <div class="number">{{ $stats['completed'] }}</div>
            </td>
            <td>
                Cancelled
                <div class="number">{{ $stats['cancelled'] }}</div>
            </td>
            <td>
                Completed Sales
                <div class="number">{{ number_format($sales, 2) }}</div>
            </td>
        </tr>
    </table>

    <div class="section">
        <h2>Category-Based Order Analysis</h2>

        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Total Orders</th>
                    <th>Pending</th>
                    <th>Approved</th>
                    <th>Completed</th>
                    <th>Cancelled</th>
                    <th>Completed Sales</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categoryReports as $report)
                    <tr>
                        <td>{{ $report['category'] }}</td>
                        <td>{{ $report['total'] }}</td>
                        <td>{{ $report['pending'] }}</td>
                        <td>{{ $report['approved'] }}</td>
                        <td>{{ $report['completed'] }}</td>
                        <td>{{ $report['cancelled'] }}</td>
                        <td>{{ number_format($report['sales'], 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No orders found for this period.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Order Details</h2>

        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->product?->name ?? 'Deleted Product' }}</td>
                        <td>{{ $order->product?->category?->name ?? 'Uncategorized' }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ number_format($order->price, 2) }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
