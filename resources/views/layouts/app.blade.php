<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PBKK — Pengenalan Framework Laravel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --laravel-red: #f53003;
            --laravel-dark: #18181b;
            --laravel-soft: #fff5f3;
        }
        body {
            background-color: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-laravel {
            background: linear-gradient(135deg, #18181b 0%, #27272a 100%);
            border-bottom: 3px solid var(--laravel-red);
        }
        .navbar-laravel .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .navbar-laravel .nav-link.active {
            color: #ffffff !important;
            background-color: rgba(245, 48, 3, 0.22);
            border-radius: 0.5rem;
        }
        .hero-laravel {
            background: linear-gradient(135deg, #18181b 0%, #2d1414 55%, #b91c1c 100%);
            color: #ffffff;
            border-radius: 1rem;
        }
        .badge-laravel {
            background-color: var(--laravel-soft);
            color: var(--laravel-red);
            border: 1px solid rgba(245, 48, 3, 0.25);
        }
        .card-hover {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            border: 1px solid #e2e8f0;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.75rem 1.5rem rgba(15, 23, 42, 0.08);
        }
        .btn-laravel {
            background-color: var(--laravel-red);
            border-color: var(--laravel-red);
            color: #ffffff;
        }
        .btn-laravel:hover {
            background-color: #d92600;
            border-color: #d92600;
            color: #ffffff;
        }
        .code-pill {
            font-family: Consolas, Monaco, monospace;
            font-size: 0.85rem;
            background-color: #f1f5f9;
            color: #b91c1c;
            padding: 0.15rem 0.45rem;
            border-radius: 0.35rem;
        }
        footer {
            margin-top: auto;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-laravel sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="fa-brands fa-laravel text-danger fs-4"></i>
                <span>PBKK Laravel</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fa-solid fa-house me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('hello.world') }}">
                            <i class="fa-solid fa-code me-1"></i> Hello World
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('halo.bro') }}">
                            <i class="fa-solid fa-route me-1"></i> Halo Bro
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ request()->routeIs('halo.juga') ? 'active' : '' }}" href="{{ route('halo.juga') }}">
                            <i class="fa-solid fa-layer-group me-1"></i> Halo Juga (Blade)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="fa-solid fa-box-open me-1"></i> Produk (MVC)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ request()->routeIs('registrasi.index') ? 'active' : '' }}" href="{{ route('registrasi.index') }}">
                            <i class="fa-solid fa-user-plus me-1"></i> Form Registrasi
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center text-muted small">
            <div>
                <i class="fa-brands fa-laravel text-danger me-1"></i>
                <strong>PBKK — Pengenalan Framework Laravel</strong> (Routing, Controller, Model Eloquent, Blade View &amp; Form Validation)
            </div>
            <div>Laravel {{ \Illuminate\Foundation\Application::VERSION }} &middot; PHP {{ PHP_VERSION }}</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
