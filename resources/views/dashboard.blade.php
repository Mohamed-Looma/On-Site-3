@extends('layouts.admin-layout')
@section('title', 'Dashboard')

@section('content')

<style>
    /* Fade-in animation */
    .lz-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: fadeIn 0.8s ease;
    }

    .lz-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .bg-lz-brown {
        background: linear-gradient(135deg, #8b4513, #5c2e0f);
    }
    .bg-lz-gold {
        background: linear-gradient(135deg, #c49b45, #a67c2e);
    }
    .bg-lz-red {
        background: linear-gradient(135deg, #b33939, #892020); /* tasty red */
    }

    .manageable-btn {
        transition: 0.3s;
    }
    .manageable-btn:hover {
        transform: scale(1.08);
    }
</style>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-4 border-bottom">
    <h1 class="h2" style="color:#5c2e0f; font-weight:700;">✨ Dashboard</h1>
</div>

<div class="row">

    <!-- Categories Card -->
    <div class="col-md-4 mb-4">
        <div class="card text-white lz-card bg-lz-brown">
            <div class="card-body">
                <h5 class="card-title">🍱 Categories</h5>
                <p class="card-text fs-5">{{ \App\Models\Category::count() }} Total</p>
                <a href="{{ route('categories.index') }}" class="btn btn-light manageable-btn">Manage</a>
            </div>
        </div>
    </div>

    <!-- Meals Card -->
    <div class="col-md-4 mb-4">
        <div class="card text-white lz-card bg-lz-gold">
            <div class="card-body">
                <h5 class="card-title">🍔 Meals</h5>
                <p class="card-text fs-5">{{ \App\Models\Meal::count() }} Total</p>
                <a href="{{ route('meals.index') }}" class="btn btn-light manageable-btn">Manage</a>
            </div>
        </div>
    </div>

    <!-- Users Card (NEW) -->
    <div class="col-md-4 mb-4">
        <div class="card text-white lz-card bg-lz-red">
            <div class="card-body">
                <h5 class="card-title">👤 Users</h5>
                <p class="card-text fs-5">{{ \App\Models\User::count() }} Total</p>
                <a href="#" class="btn btn-light manageable-btn">View Users</a>
            </div>
        </div>
    </div>

</div>

@endsection
