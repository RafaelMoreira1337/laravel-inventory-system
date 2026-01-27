@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 mb-2">Dashboard</h1>
                    <p class="text-muted mb-4">Gestão de produtos, categorias e movimentos de stock.</p>

                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-primary" href="{{ route('products.index') }}">
                            <i class="bi bi-box me-1"></i> Produtos
                        </a>
                        <a class="btn btn-outline-primary" href="{{ route('categories.index') }}">
                            <i class="bi bi-tags me-1"></i> Categorias
                        </a>
                        <a class="btn btn-outline-secondary" href="{{ route('stock-movements.create') }}">
                            <i class="bi bi-arrow-left-right me-1"></i> Movimento de stock
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="fw-semibold">Sugestões</div>
                        <i class="bi bi-lightbulb"></i>
                    </div>
                    <ul class="text-muted mb-0">
                        <li>Cria categorias primeiro.</li>
                        <li>Depois cria produtos.</li>
                        <li>Regista movimentos para atualizar stock.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
