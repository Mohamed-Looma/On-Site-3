<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Menu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom LZEEZ Premium Design -->
    <style>
        /* Global fade animation */
        .fade-up {
            animation: fadeUp 0.9s ease-in-out;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
                        url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 130px 0;
            text-align: center;
            animation: fadeUp 1.2s ease;
            letter-spacing: 0.6px;
        }

        .hero-section h1 {
            font-size: 4rem;
            font-weight: 700;
            color: #ffdd9b;
            text-shadow: 0 3px 8px rgba(0,0,0,0.7);
        }

        .hero-section p {
            font-size: 1.3rem;
            opacity: 0.9;
        }

        /* Category Filter Buttons */
        .category-btn {
            border-radius: 30px;
            padding: 8px 22px;
            border: 2px solid #5c2e0f;
            color: #5c2e0f;
            transition: 0.3s;
            font-weight: 600;
        }
        .category-btn:hover {
            background: #5c2e0f;
            color: white;
            transform: translateY(-2px);
        }
        .category-btn.active {
            background: #5c2e0f !important;
            color: white !important;
        }

        /* Meal Card */
        .menu-card {
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            transition: transform 0.35s, box-shadow 0.35s;
        }
        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
        }

        .card-img-top {
            height: 220px;
            object-fit: cover;
        }

        /* Add to Cart Button */
        .btn-gold {
            background: linear-gradient(135deg, #c49b45, #a67c2e);
            color: white;
            border: none;
            font-weight: bold;
            transition: 0.3s;
            border-radius: 8px;
        }
        .btn-gold:hover {
            transform: scale(1.07);
            box-shadow: 0 4px 15px rgba(0,0,0,0.25);
            color: white;
        }

        /* Price */
        .price-tag {
            color: #a67c2e;
            font-weight: 700;
            font-size: 1.4rem;
        }

        /* Footer */
        footer {
            background: #2b1c10;
            color: #f5e4c3;
            text-align: center;
        }
        footer h5 {
            color: #ffdd9b;
        }
    </style>
</head>

<body>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container fade-up">
            <h1>Gourmet Haven</h1>
            <p class="lead">Savor the finest culinary creations crafted with passion</p>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="container my-5 fade-up">

        <h2 class="text-center mb-4" style="color:#5c2e0f; font-weight:700;">🍽 Our Menu</h2>

        <!-- Category Filter -->
        <div class="text-center mb-4">
            <a href="{{ route('home') }}"
               class="category-btn m-1 {{ request()->routeIs('home') ? 'active' : '' }}">
                Show All
            </a>

            @foreach($categories as $category)
            <a href="{{ route('category.filter', $category->id) }}"
               class="category-btn m-1 {{ request()->is('category/' . $category->id) ? 'active' : '' }}">
                {{ $category->name }}
            </a>
            @endforeach
        </div>

        <!-- Meals Grid -->
        <div class="row fade-up">

            @forelse($meals as $meal)
            <div class="col-md-4 mb-4">
                <div class="card menu-card h-100">
                    
                    @if($meal->image)
                    <img src="{{ asset('storage/' . $meal->image) }}" 
                         class="card-img-top" alt="{{ $meal->name }}">
                    @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                        <span class="text-muted">No Image</span>
                    </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $meal->name }}</h5>

                        <p class="card-text flex-grow-1">
                            {{ Str::limit($meal->description, 100) }}
                        </p>

                        <div class="mt-auto">
                            <p class="price-tag">${{ number_format($meal->price, 2) }}</p>
                            <p class="text-muted">Category: {{ $meal->category->name }}</p>

                            <button class="btn btn-gold w-100">Add to Cart</button>
                        </div>
                    </div>

                </div>
            </div>
            @empty

            <div class="col-12">
                <div class="alert alert-info text-center">
                    No meals available for this category.
                </div>
            </div>

            @endforelse

        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 mt-5">
        <div class="container">
            <h5>Gourmet Haven</h5>
            <p>123 Culinary Street, Foodville<br>
               Open Tuesday - Sunday, 11am - 10pm</p>
            <p class="mb-0">&copy; 2024 Gourmet Haven. All rights reserved.</p>
        </div>
    </footer>

    <script src="htt
