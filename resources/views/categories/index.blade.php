
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            font-size: 27px;
            color: #172554;
        }

        .back-btn {
            background: #334155;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,.05);
        }

        .card h2 {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .add-form {
            display: flex;
            gap: 12px;
        }

        input {
            flex: 1;
            min-width: 0;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
        }

        button {
            border: none;
            cursor: pointer;
            padding: 11px 17px;
            border-radius: 7px;
            font-weight: bold;
            color: white;
        }

        .add-btn {
            background: #2563eb;
        }

        .update-btn {
            background: #0d9488;
        }

        .delete-btn {
            background: #dc2626;
        }

        .edit-form {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 8px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        @media(max-width: 600px) {
            body {
                padding: 20px 10px;
            }

            .add-form {
                flex-direction: column;
            }

            .card {
                padding: 15px;
            }

            .table-wrapper {
                overflow-x: auto;
            }

            table {
                min-width: 600px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Category Management</h1>

        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            Back to Dashboard
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Add Category --}}
    <div class="card">

        <h2>Add New Category</h2>

        <form action="{{ route('admin.categories.store') }}"
              method="POST"
              class="add-form">

            @csrf

            <input
                type="text"
                name="name"
                placeholder="Enter category name..."
                value="{{ old('name') }}"
                required
            >

            <button type="submit" class="add-btn">
                + Add Category
            </button>

        </form>

        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

    </div>

    {{-- Categories Table --}}
    <div class="card">

        <h2>All Categories ({{ $categories->count() }})</h2>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category Name</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($categories as $category)

                    <tr>

                        <td>{{ $category->id }}</td>

                        <td>

                            <strong>{{ $category->name }}</strong>

                            {{-- Edit Form --}}
                            <form
                                action="{{ route('admin.categories.update', $category->id) }}"
                                method="POST"
                                class="edit-form"
                            >

                                @csrf
                                @method('PUT')

                                <input
                                    type="text"
                                    name="name"
                                    value="{{ $category->name }}"
                                    required
                                >

                                <button type="submit" class="update-btn">
                                    Update
                                </button>

                            </form>

                            @error('name')
                                <div class="error">{{ $message }}</div>
                            @enderror

                        </td>

                        <td>
                            {{ $category->created_at?->format('Y-m-d') ?? 'N/A' }}
                        </td>

                        <td>

                            <form
                                action="{{ route('admin.categories.destroy', $category->id) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this category?')"
                            >

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="empty">
                            No categories found. Add your first category!
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
