
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Reports</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .report-container {
            width: 100%;
            max-width: 650px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.07);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #172554;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            color: #334155;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            background: white;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .date-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .generate-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .generate-btn:hover {
            background: #1d4ed8;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            text-decoration: none;
        }

        @media(max-width: 550px) {
            .date-row {
                grid-template-columns: 1fr;
            }

            .report-container {
                padding: 23px;
            }
        }
    </style>
</head>

<body>

<div class="report-container">

    <div class="header">
        <h1>Order Analytics Report</h1>
        <p>Generate date-based and category-based sales reports.</p>
    </div>

    @if ($errors->any())
        <div class="error" style="margin-bottom: 20px;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.reports.orders.generate') }}"
          method="GET">

        <div class="date-row">

            <div class="form-group">
                <label for="from">Start Date</label>
                <input type="date"
                       id="from"
                       name="from"
                       value="{{ old('from', now()->startOfMonth()->format('Y-m-d')) }}"
                       required>
            </div>

            <div class="form-group">
                <label for="to">End Date</label>
                <input type="date"
                       id="to"
                       name="to"
                       value="{{ old('to', now()->format('Y-m-d')) }}"
                       required>
            </div>

        </div>

        <div class="form-group">
            <label for="category_id">Product Category</label>

            <select name="category_id" id="category_id">
                <option value="">All Categories</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <button type="submit" class="generate-btn">
            Generate PDF Report
        </button>

    </form>

    <a href="{{ route('admin.dashboard') }}" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
