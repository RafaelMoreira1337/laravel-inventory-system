@extends('layouts.app')

@section('title', 'Produto')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h1 class="h3 mb-1">{{ $product->name }}</h1>
            <div class="text-muted">
                SKU: <strong>{{ $product->sku }}</strong> ·
                Categoria: <strong>{{ $product->category?->name ?? '-' }}</strong>
            </div>
        </div>

        <div class="text-end">
            <div class="fs-5">Stock atual</div>
            <div class="display-6">{{ $product->stock }}</div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex gap-2 mb-3">
        <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">Voltar</a>
        <a class="btn btn-primary" href="{{ route('stock-movements.create') }}">Novo movimento</a>
        <a class="btn btn-outline-secondary" href="{{ route('products.edit', $product) }}">Editar produto</a>
    </div>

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
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($product->stockMovements as $m)
                        <tr>
                            <td>{{ $m->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                @if($m->type === 'in')
                                    <span class="badge text-bg-success">Entrada</span>
                                @elseif($m->type === 'out')
                                    <span class="badge text-bg-danger">Saída</span>
                                @else
                                    <span class="badge text-bg-warning">Ajuste</span>
                                @endif
                            </td>
                            <td class="text-end">{{ $m->quantity }}</td>
                            <td>{{ $m->reason ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted p-4">Sem movimentos ainda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
