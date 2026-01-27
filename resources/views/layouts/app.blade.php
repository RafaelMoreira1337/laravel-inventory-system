<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventário')</title>
    @vite(['resources/js/app.js'])
</head>
<body class="bg-body-tertiary">

<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ url('/') }}">
            <i class="bi bi-box-seam me-1"></i> Inventário
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                        <i class="bi bi-house me-1"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('products*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        <i class="bi bi-box me-1"></i> Produtos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('categories*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                        <i class="bi bi-tags me-1"></i> Categorias
                    </a>
                </li>
            </ul>

            <div class="d-flex gap-2">
                <a class="btn btn-primary btn-sm" href="{{ route('stock-movements.create') }}">
                    <i class="bi bi-arrow-left-right me-1"></i> Novo movimento
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center">
            <i class="bi bi-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="py-4 border-top bg-white">
    <div class="container text-muted small d-flex justify-content-between">
        <span>Inventário · Laravel</span>
        <span>{{ now()->format('Y') }}</span>
    </div>
</footer>

</body>
</html>
