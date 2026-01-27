<!doctype html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventário')</title>
    @vite(['resources/js/app.js'])

    <style>
        .topbar {
            background: #0f172a; /* navy */
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }
        .topbar .sub { opacity: .75; }
        .wrap { max-width: 1100px; }

        /* fundo discreto premium */
        body{
            background:
                radial-gradient(900px 420px at 20% 0%, rgba(13,110,253,.10), transparent 60%),
                radial-gradient(900px 420px at 90% -10%, rgba(32,201,151,.10), transparent 60%),
                var(--bs-body-bg);
        }

        .footer-muted { opacity: .85; }
    </style>
</head>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(el => new bootstrap.Tooltip(el))
})
</script>


<body class="bg-body-tertiary min-vh-100 d-flex flex-column">

<nav class="navbar topbar">
    <div class="container wrap">
        <div class="w-100 d-flex justify-content-center">
            <a href="{{ url('/') }}" class="text-center py-3 text-decoration-none text-white">
                <div class="fw-semibold fs-5">
                    <i class="bi bi-box-seam me-1"></i> Sistema de Inventário
                </div>
                <div class="small sub">Rafael Moreira</div>
            </a>
        </div>
    </div>
</nav>



<main class="container wrap py-4 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center shadow-sm">
            <i class="bi bi-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="bg-white border-top mt-auto">
    <div class="container wrap py-3 text-center small fw-semibold" style="color:#0f172a;">
        Inventário Laravel · Desenvolvido por Rafael Moreira · {{ now()->format('Y') }}
    </div>
</footer>


</body>
</html>
