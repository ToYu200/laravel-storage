<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Storage of Things @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 25%, #2d2d2d 50%, #3a3a3a 75%, #4a4a4a 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            min-height: 100vh;
            color: #2d3748;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.15) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #ffffff !important;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            letter-spacing: -0.5px;
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 12px;
            transition: all 0.3s ease;
            margin: 0 0.25rem;
        }
        
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff !important;
            transform: translateY(-2px);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            padding: 2rem;
            transition: all 0.3s ease;
        }
        
        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.5);
        }
        
        .btn-modern {
            border-radius: 16px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }
        
        .btn-primary-modern {
            background: linear-gradient(135deg, #2d2d2d 0%, #4a4a4a 100%);
            color: white;
        }
        
        .btn-success-modern {
            background: linear-gradient(135deg, #3a3a3a 0%, #5a5a5a 100%);
            color: white;
        }
        
        .btn-danger-modern {
            background: linear-gradient(135deg, #4a2a2a 0%, #6a3a3a 100%);
            color: white;
        }
        
        .btn-info-modern {
            background: linear-gradient(135deg, #3a3a4a 0%, #5a5a6a 100%);
            color: white;
        }
        
        .btn-warning-modern {
            background: linear-gradient(135deg, #4a3a2a 0%, #6a5a4a 100%);
            color: white;
        }
        
        .btn-secondary-modern {
            background: rgba(255, 255, 255, 0.3);
            color: #2d3748;
            backdrop-filter: blur(10px);
        }
        
        .form-control-modern {
            background: rgba(255, 255, 255, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 16px;
            padding: 0.75rem 1.25rem;
            color: #2d3748;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        
        .form-control-modern:focus {
            background: rgba(255, 255, 255, 0.5);
            border-color: rgba(255, 255, 255, 0.6);
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.3);
            color: #2d3748;
        }
        
        .form-control-modern::placeholder {
            color: rgba(45, 55, 72, 0.6);
        }
        
        select.form-control-modern {
            cursor: pointer;
        }
        
        select.form-control-modern option {
            background: rgba(255, 255, 255, 0.95);
            color: #2d3748;
        }
        
        .alert-modern {
            border-radius: 16px;
            border: none;
            backdrop-filter: blur(10px);
            padding: 1rem 1.5rem;
        }
        
        .alert-success-modern {
            background: rgba(90, 90, 90, 0.3);
            color: #ffffff;
        }
        
        .alert-danger-modern {
            background: rgba(90, 50, 50, 0.3);
            color: #ffffff;
        }
        
        .alert-info-modern {
            background: rgba(70, 70, 90, 0.3);
            color: #ffffff;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .text-white-shadow {
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .card-modern {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .card-modern:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.5);
        }
        
        .badge-modern {
            border-radius: 12px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }
        
        main {
            padding: 2rem 0;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-box-seam me-2"></i>Storage of Things
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">

                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Вход
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="bi bi-person-plus me-1"></i> Регистрация
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <span class="nav-link text-white-shadow">
                            <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('things.index') }}">
                            <i class="bi bi-box-seam me-1"></i> Мои вещи
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('places.index') }}">
                            <i class="bi bi-house-door me-1"></i> Мои места
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('received.things') }}">
                            <i class="bi bi-gift me-1"></i> Полученные
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('things.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> Добавить
                        </a>
                    </li>

                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link text-white p-0 border-0 bg-transparent">
                                <i class="bi bi-box-arrow-right me-1"></i> Выход
                            </button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

    <main class="container">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
