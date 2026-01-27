@extends('layouts.app')

@section('title', 'Home')

@section('content')
<style>
    /* Painel do cabeçalho (cartão maior no topo) */
    .panel {
        border: 1px solid rgba(0,0,0,.075);
        box-shadow: 0 .7rem 1.6rem rgba(0,0,0,.08);
    }

    /* Cartões/tiles clicáveis */
    .tile {
        border: 1px solid rgba(0,0,0,.08);
        transition: transform .12s ease, box-shadow .12s ease, border-color .12s ease;
        border-radius: 1rem;
        background: #fff;
    }

    /* Efeito hover dos tiles */
    .tile:hover {
        transform: translateY(-2px);
        box-shadow: 0 .9rem 1.8rem rgba(0,0,0,.12);
        border-color: rgba(0,0,0,.12);
    }

    /* Link dentro do tile (ocupa o tile todo) */
    .tile a {
        color: inherit;
        text-decoration: none;
        display: block;
    }

    /* Ícone dentro do tile */
    .tile-icon {
        width: 44px;
        height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: .9rem;
        border: 1px solid rgba(0,0,0,.08);
        background: rgba(255,255,255,.9);
    }
</style>

<div class="row g-4">

    {{-- Cabeçalho da home --}}
    <div class="col-12">
        <div class="p-4 p-md-5 bg-white rounded-4 panel">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="text-muted small mb-1">Painel</div>
                    <h1 class="h3 fw-semibold mb-1">Escolhe uma opção</h1>
                    <p class="text-muted mb-0">Acede rapidamente às principais áreas.</p>
                </div>

                <!-- Atalho para criar um novo movimento de stock -->
                <div class="d-flex gap-2">
                    <a class="btn btn-primary" href="{{ route('stock-movements.create') }}">
                        <i class="bi bi-plus-circle me-1"></i> Novo movimento
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tiles de navegação --}}
    <div class="col-md-6 col-lg-4">
        <div class="tile h-100">
            <a href="{{ route('products.index') }}" class="p-4">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="tile-icon mb-3"><i class="bi bi-box fs-4"></i></div>
                        <div class="fw-semibold">Produtos</div>
                        <div class="text-muted small">Criar, editar e listar</div>
                    </div>
                    <i class="bi bi-arrow-right text-muted"></i>
                </div>
            </a>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="tile h-100">
            <a href="{{ route('categories.index') }}" class="p-4">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="tile-icon mb-3"><i class="bi bi-tags fs-4"></i></div>
                        <div class="fw-semibold">Categorias</div>
                        <div class="text-muted small">Organização por grupos</div>
                    </div>
                    <i class="bi bi-arrow-right text-muted"></i>
                </div>
            </a>
        </div>
    </div>

    <div class="col-md-12 col-lg-4">
        <div class="tile h-100">
            <a href="{{ route('stock-movements.index') }}" class="p-4">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="tile-icon mb-3"><i class="bi bi-arrow-left-right fs-4"></i></div>
                        <div class="fw-semibold">Movimentos</div>
                        <div class="text-muted small">Entrada e saída de stock</div>
                    </div>
                    <i class="bi bi-arrow-right text-muted"></i>
                </div>
            </a>
        </div>
    </div>

    {{-- Nota/disclaimer final --}}
    <div class="col-12">
        <div class="text-muted small text-center">
            Dica: mantém os movimentos atualizados para refletir o stock real.
        </div>
    </div>

    {{-- Cartões de estatísticas --}}
    <div class="col-12">
        <div class="row g-3">

            <!-- Total de produtos -->
            <div class="col-sm-6 col-lg-3">
                <div class="tile h-100">
                    <div class="p-4">
                        <div class="d-flex align-items-start justify-content-between">
                            <div>
                                <div class="tile-icon mb-3"><i class="bi bi-box fs-4"></i></div>
                                <div class="text-muted small">Produtos</div>
                                <div class="fw-semibold fs-4">{{ $totalProducts }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total de categorias -->
            <div class="col-sm-6 col-lg-3">
                <div class="tile h-100">
                    <div class="p-4">
                        <div class="d-flex align-items-start justify-content-between">
                            <div>
                                <div class="tile-icon mb-3"><i class="bi bi-tags fs-4"></i></div>
                                <div class="text-muted small">Categorias</div>
                                <div class="fw-semibold fs-4">{{ $totalCategories }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total de unidades em stock -->
            <div class="col-sm-6 col-lg-3">
                <div class="tile h-100">
                    <div class="p-4">
                        <div class="d-flex align-items-start justify-content-between">
                            <div>
                                <div class="tile-icon mb-3"><i class="bi bi-stack fs-4"></i></div>
                                <div class="text-muted small">Unidades em stock</div>
                                <div class="fw-semibold fs-4">{{ $totalStock }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Produtos com stock baixo -->
            <div class="col-sm-6 col-lg-3">
                <div class="tile h-100">
                    <div class="p-4">
                        <div class="d-flex align-items-start justify-content-between">
                            <div>
                                <div class="tile-icon mb-3"><i class="bi bi-exclamation-triangle fs-4"></i></div>
                                <div class="text-muted small">Stock baixo (≤ 5)</div>
                                <div class="fw-semibold fs-4">{{ $lowStockCount }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Valor total do inventário (stock × preço) -->
            <div class="col-12">
                <div class="tile">
                    <div class="p-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="tile-icon">
                                    <i class="bi bi-currency-euro fs-4"></i>
                                </div>
                                <div>
                                    <div class="text-muted small">Valor estimado do inventário</div>
                                    <div class="fw-semibold fs-4">
                                        {{ number_format($inventoryValue, 2, ',', '.') }} €
                                    </div>
                                </div>
                            </div>
                            <div class="text-muted small">
                                (stock × preço)
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
