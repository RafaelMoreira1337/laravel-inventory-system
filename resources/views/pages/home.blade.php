@extends('layouts.app')

@section('title', 'Home')

@section('content')
<style>
    .panel {
        border: 1px solid rgba(0,0,0,.075);
        box-shadow: 0 .7rem 1.6rem rgba(0,0,0,.08);
    }
    .tile {
        border: 1px solid rgba(0,0,0,.08);
        transition: transform .12s ease, box-shadow .12s ease, border-color .12s ease;
        border-radius: 1rem;
        background: #fff;
    }
    .tile:hover {
        transform: translateY(-2px);
        box-shadow: 0 .9rem 1.8rem rgba(0,0,0,.12);
        border-color: rgba(0,0,0,.12);
    }
    .tile a { color: inherit; text-decoration: none; display: block; }
    .tile-icon {
        width: 44px; height: 44px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: .9rem;
        border: 1px solid rgba(0,0,0,.08);
        background: rgba(255,255,255,.9);
    }
</style>

<div class="row g-4">

    {{-- cabeçalho da home: só 1 frase curta --}}
    <div class="col-12">
        <div class="p-4 p-md-5 bg-white rounded-4 panel">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="text-muted small mb-1">Painel</div>
                    <h1 class="h3 fw-semibold mb-1">Escolhe uma opção</h1>
                    <p class="text-muted mb-0">Acede rapidamente às principais áreas.</p>
                </div>

                <div class="d-flex gap-2">
                    <a class="btn btn-primary" href="{{ route('stock-movements.create') }}">
                        <i class="bi bi-plus-circle me-1"></i> Novo movimento
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- tiles --}}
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

    {{-- linha final discreta (não repete “sobre”) --}}
    <div class="col-12">
        <div class="text-muted small text-center">
            Dica: mantém os movimentos atualizados para refletir o stock real.
        </div>
    </div>

</div>
@endsection
