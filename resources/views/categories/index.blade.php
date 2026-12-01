
@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Category Management</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Add Category Form --}}
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <input
            type="text"
            name="name"
            placeholder="Enter category name"
            required
        >

        @error('name')
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <button type="submit">
            Add Category
        </button>
    </form>

    <hr>

    {{-- Categories List --}}
    <h3>Existing Categories</h3>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>

                    <td>
                        <form
                            action="{{ route('categories.destroy', $category->id) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No categories found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
