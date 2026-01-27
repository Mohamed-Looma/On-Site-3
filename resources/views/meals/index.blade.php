@extends('layouts.admin-layout')
@section('title', 'Meals')
@section('content')

<style>
    /* Fade animation */
    .lz-fade {
        animation: fadeIn 0.7s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Add Meal button */
    .lz-btn-gold {
        background: linear-gradient(135deg, #c49b45, #a67c2e);
        border: none;
        color: white !important;
        font-weight: bold;
        padding: 10px 18px;
        border-radius: 8px;
        transition: 0.3s ease;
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
        transition: 0.3s ease;
    }
    .lz-table tbody tr:hover {
        background: rgba(255, 210, 150, 0.25);
        transform: scale(1.01);
    }

    /* Image styling */
    .meal-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    .img-placeholder {
        width: 60px;
        height: 60px;
        background: #f7e7d1;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: bold;
        color: #5c2e0f;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    /* Buttons */
    .btn-warning:hover,
    .btn-danger:hover {
        transform: scale(1.05);
        transition: 0.2s;
    }
</style>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom lz-fade">
    <h1 class="h2" style="color:#5c2e0f; font-weight:700;">🍔 Meals</h1>

    <a href="{{ route('meals.create') }}" class="lz-btn-gold">
        ➕ Add Meal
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
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th width="200">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($meals as $meal)
            <tr>
                <td>
                    @if($meal->image)
                        <img src="{{ asset('storage/' . $meal->image) }}" 
                             alt="{{ $meal->name }}" class="meal-img">
                    @else
                        <div class="d-flex img-placeholder align-items-center justify-content-center">
                            No Image
                        </div>
                    @endif
                </td>

                <td>{{ $meal->name }}</td>
                <td>${{ number_format($meal->price, 2) }}</td>
                <td>{{ $meal->category->name }}</td>

                <td>
                    <a href="{{ route('meals.edit', $meal) }}" 
                       class="btn btn-warning btn-sm">✏ Edit</a>

                    <form action="{{ route('meals.destroy', $meal) }}"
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
