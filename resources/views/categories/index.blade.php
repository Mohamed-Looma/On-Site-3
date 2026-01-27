@extends('layouts.admin-layout')
@section('title', 'Categories')
@section('content')

<style>
    /* Fade effect */
    .lz-fade {
        animation: fadeIn 0.7s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Button (Add Category) */
    .lz-btn-gold {
        background: linear-gradient(135deg, #c49b45, #a67c2e);
        border: none;
        color: white !important;
        font-weight: bold;
        padding: 10px 18px;
        border-radius: 8px;
        transition: 0.3s;
    }

    .lz-btn-gold:hover {
        transform: scale(1.07);
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    /* Table styling */
    .lz-table {
        border-radius: 12px;
        overflow: hidden;
        background: #fffaf3;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .lz-table thead {
        background: linear-gradient(135deg, #8b4513, #5c2e0f);
        color: white;
        font-size: 1.1rem;
    }

    .lz-table tbody tr {
        transition: 0.3s;
    }

    .lz-table tbody tr:hover {
        background: rgba(255, 210, 150, 0.25);
        transform: scale(1.01);
    }

    .btn-warning {
        transition: 0.3s;
    }
    .btn-warning:hover {
        transform: scale(1.05);
    }

    .btn-danger:hover {
        transform: scale(1.05);
    }

</style>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom lz-fade">
    <h1 class="h2" style="color:#5c2e0f; font-weight:700;">🍱 Categories</h1>

    <a href="{{ route('categories.create') }}" class="lz-btn-gold">
        ➕ Add Category
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success lz-fade">
        {{ session('success') }}
    </div>
@endif

<div class="table-responsive lz-fade">
    <table class="table table-bordered lz-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th width="200">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>
                    <a href="{{ route('categories.edit', $category) }}" 
                       class="btn btn-warning btn-sm">✏ Edit</a>

                    <form action="{{ route('categories.destroy', $category) }}" 
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure?')">
                                🗑 Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
</div>

@endsection
