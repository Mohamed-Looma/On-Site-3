<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom LZEEZ (لذيذ) Style -->
    <style>
        body {
            background: #faf7f2; /* soft cream */
            font-family: 'Cairo', sans-serif;
            animation: pageFade 0.7s ease-in-out;
        }

        @keyframes pageFade {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Sidebar */
        .sidebar {
            background: linear-gradient(180deg, #8b4513, #5c2e0f); /* warm brown gradient */
            min-height: 100vh;
            color: #fff;
            box-shadow: 3px 0 10px rgba(0,0,0,0.15);
            animation: slideIn 0.6s ease;
        }

        @keyframes slideIn {
            from { transform: translateX(-30px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .sidebar h4 {
            color: #ffd78a;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .nav-link {
            color: #ffeccb !important;
            padding: 12px 20px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .nav-link:hover {
            background: rgba(255, 220, 150, 0.25);
            padding-left: 25px;
        }

        /* Main Content */
        main {
            animation: fadeIn 0.7s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Logout Button */
        .btn-danger {
            background-color: #c0392b;
            border: none;
            transition: 0.3s;
        }

        .btn-danger:hover {
            background-color: #e74c3c;
            transform: scale(1.03);
        }
    </style>

    <!-- Google Font: Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-4 text-center">
                    <h4>🍽️ DASH BOARD</h4>
                    <ul class="nav flex-column mt-4">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">📊 Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('categories.index') }}">🍱 Categories</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('meals.index') }}">🍔 Meals</a>
                        </li>
                        <li class="nav-item mt-3 px-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100">🚪 Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
