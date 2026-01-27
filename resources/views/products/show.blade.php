@extends('layouts.app')

@section('title', 'Produto')

@section('content')
    <!-- Cabeçalho: nome do produto + meta-info e stock atual -->
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <!-- Nome do produto -->
            <h1 class="h3 mb-1">{{ $product->name }}</h1>

            <!-- Informação resumida: SKU e categoria -->
            <div class="text-muted">
                SKU: <strong>{{ $product->sku }}</strong> ·
                Categoria: <strong>{{ $product->category?->name ?? '-' }}</strong>
            </div>
        </div>

        <!-- Stock atual (destaque) -->
        <div class="text-end">
            <div class="fs-5">Stock atual</div>
            <div class="display-6">{{ $product->stock }}</div>
        </div>
    </div>

    <!-- Mensagem de sucesso (se existir) -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Botões de ação -->
    <div class="d-flex gap-2 mb-3">
        <!-- Voltar à listagem -->
        <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">
            Voltar
        </a>

        <!-- Criar novo movimento de stock -->
        <a class="btn btn-primary" href="{{ route('stock-movements.create') }}">
            Novo movimento
        </a>

        <!-- Editar produto -->
        <a class="btn btn-outline-secondary" href="{{ route('products.edit', $product) }}">
            Editar produto
        </a>
    </div>

    <!-- Cartão com histórico de movimentos -->
    <div class="card">
        <div class="card-header">
            <strong>Histórico de movimentos</strong>
        </div>

        <div class="card-body p-0">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 160px;">Data</th>
                        <th style="width: 120px;">Tipo</th>
                        <th class="text-end" style="width: 120px;">Quantidade</th>
                        <th style="width: 180px;">Utilizador</th>
                        <th>Motivo</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- Percorre os movimentos do produto -->
                    @forelse($product->stockMovements as $m)
                        <tr>
                            <!-- Data/hora do movimento -->
                            <td>{{ $m->created_at->format('Y-m-d H:i') }}</td>

                            <!-- Tipo do movimento com badge -->
                            <td>
                                @if($m->type === 'in')
                                    <span class="badge text-bg-success">Entrada</span>
                                @elseif($m->type === 'out')
                                    <span class="badge text-bg-danger">Saída</span>
                                @else
                                    <span class="badge text-bg-warning">Ajuste</span>
                                @endif
                            </td>

                            <!-- Quantidade movimentada -->
                            <td class="text-end">{{ $m->quantity }}</td>

                            <!-- Utilizador que fez o movimento -->
                            <td class="text-muted">{{ $m->user?->name ?? '—' }}</td>

                            <!-- Motivo (se existir) -->
                            <td>{{ $m->reason ?? '-' }}</td>
                        </tr>
                    @empty
                        <!-- Estado vazio (sem movimentos) -->
                        <tr>
                            <td colspan="5" class="text-center text-muted p-4">
                                Sem movimentos ainda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
