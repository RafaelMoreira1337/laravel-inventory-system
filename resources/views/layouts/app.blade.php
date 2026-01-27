<!doctype html>
<html lang="pt">
<head>
    <!-- Metadados base do documento (charset + responsive) -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Título dinâmico via Blade: usa @yield('title') ou "Inventário" por defeito -->
    <title>@yield('title', 'Inventário')</title>

    <!-- Carrega os assets compilados pelo Vite (JS/CSS da app) -->
    @vite(['resources/js/app.js'])

    <style>
        /* Barra superior (topbar): fundo azul escuro, texto branco e separador inferior subtil */
        .topbar {
            background: #0f172a; /* navy */
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        /* Texto secundário na topbar com menor opacidade */
        .topbar .sub { opacity: .75; }

        /* Limita a largura do conteúdo para manter layout "centrado" e consistente */
        .wrap { max-width: 1100px; }

        /* Fundo "premium" discreto com gradientes radiais por trás do conteúdo */
        body{
            background:
                radial-gradient(900px 420px at 20% 0%, rgba(13,110,253,.10), transparent 60%),
                radial-gradient(900px 420px at 90% -10%, rgba(32,201,151,.10), transparent 60%),
                var(--bs-body-bg);
        }

        /* Chips do topo (links/botões) com estilo consistente */
        .top-actions .chip{
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .35rem .6rem;
            border-radius: 999px;
            font-size: .85rem;
            text-decoration: none;
            color: rgba(255,255,255,.85);
            border: 1px solid rgba(255,255,255,.18);
            background: rgba(255,255,255,.06);
            line-height: 1.1;
        }

        /* Hover intencionalmente "neutro" (mantém o mesmo aspeto) */
        .top-actions .chip:hover{
            color: rgba(255,255,255,.85);
            background: rgba(255,255,255,.06);
            border-color: rgba(255,255,255,.18);
        }

        /* Saudação no topo */
        .top-actions .hello{
            color: rgba(255,255,255,.70);
            font-size: .85rem;
            white-space: nowrap;
        }
    </style>
</head>

<script>
/* Inicializa tooltips do Bootstrap assim que o DOM estiver pronto */
document.addEventListener('DOMContentLoaded', function () {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(el => new bootstrap.Tooltip(el))
})
</script>

<body class="bg-body-tertiary min-vh-100 d-flex flex-column">
<!--
  Body com classes Bootstrap:
  - bg-body-tertiary: fundo suave
  - min-vh-100: ocupa altura total do ecrã
  - d-flex flex-column: layout em coluna para permitir footer "colado" ao fundo
-->

<nav class="navbar topbar">
    <div class="container wrap">
        <div class="w-100 text-center py-3 position-relative">

            <!--
              Ações no topo:
              - Mobile (d-md-none): aparecem centradas por baixo
              - Desktop (d-none d-md-block): aparecem no canto superior direito
            -->

            <!-- Ações para mobile -->
            <div class="top-actions d-flex justify-content-center mt-2 d-md-none">
                @auth
                    <!-- Se o utilizador estiver autenticado: mostra saudação e botão de logout -->
                    <div class="d-flex align-items-center gap-2">
                        <span class="hello">
                            Olá, <span class="text-white fw-semibold">{{ auth()->user()->name }}</span>
                        </span>

                        <!-- Logout deve ser POST (boa prática/segurança); inclui CSRF -->
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button class="chip" type="submit">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Se não estiver autenticado: mostra links de login e registo -->
                    <div class="d-flex gap-2">
                        <a class="chip" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                        <a class="chip" href="{{ route('register') }}">
                            <i class="bi bi-person-plus"></i> Registar
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Ações para desktop -->
            <div class="top-actions position-absolute top-0 end-0 p-2 p-md-3 d-none d-md-block">
                @auth
                    <div class="d-flex align-items-center gap-2">
                        <!-- Em ecrãs grandes, mostra também a saudação -->
                        <span class="hello d-none d-lg-inline">
                            Olá, <span class="text-white fw-semibold">{{ auth()->user()->name }}</span>
                        </span>

                        <!-- Logout via POST + CSRF -->
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button class="chip" type="submit">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Links de login/registo (desktop) -->
                    <div class="d-flex gap-2">
                        <a class="chip" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                        <a class="chip" href="{{ route('register') }}">
                            <i class="bi bi-person-plus"></i> Registar
                        </a>
                    </div>
                @endauth
            </div>

            <!--
              Centro do header:
              Link para a home com o "branding" do sistema.
              Mantém-se sempre visível e centrado.
            -->
            <a href="{{ url('/') }}" class="text-decoration-none text-white">
                <div class="fw-semibold fs-5">
                    <i class="bi bi-box-seam me-1"></i> Sistema de Inventário
                </div>
                <div class="small sub">Rafael Moreira</div>
            </a>

        </div>
    </div>
</nav>

<main class="container wrap py-4 flex-grow-1">
    <!-- Mostra mensagem flash de sucesso (quando existe) -->
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center shadow-sm">
            <i class="bi bi-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <!-- Zona onde cada página injeta o seu conteúdo -->
    @yield('content')
</main>

<footer class="bg-white border-top mt-auto">
    <!-- Footer fixo no fundo graças ao flex do body e mt-auto -->
    <div class="container wrap py-3 text-center small fw-semibold" style="color:#0f172a;">
        <!-- Ano atual gerado pelo Laravel -->
        Inventário Laravel · Desenvolvido por Rafael Moreira · {{ now()->format('Y') }}
    </div>
</footer>

</body>
</html>
