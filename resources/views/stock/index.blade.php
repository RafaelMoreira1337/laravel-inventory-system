@extends('layouts.app')

@section('title', 'Movimentos')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <!-- Título e subtítulo da página -->
        <h1 class="h3 mb-1">Movimentos</h1>
        <div class="text-muted">Histórico completo de movimentos</div>
    </div>

    <!-- Botão para criar novo movimento -->
    <a href="{{ route('stock-movements.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Novo movimento
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <!-- Tabela de movimentos de stock -->
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-muted">
                        <th style="width:90px;">ID</th>
                        <th>Produto</th>
                        <th style="width:140px;">Tipo</th>
                        <th class="text-end" style="width:140px;">Quantidade</th>
                        <th style="width:200px;">Utilizador</th>
                        <th style="width:220px;">Data</th>
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Percorre todos os movimentos -->
                    @forelse($movements as $m)
                        <tr>
                            <!-- ID do movimento -->
                            <td class="fw-semibold">{{ $m->id }}</td>

                            <!-- Produto associado ao movimento -->
                            <td>
                                <div class="fw-semibold">{{ $m->product?->name ?? '—' }}</div>
                                <div class="text-muted small">{{ $m->product?->sku ?? '' }}</div>
                            </td>

                            <!-- Tipo de movimento (entrada, saída ou ajuste) -->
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
                            <td class="text-end fw-semibold">
                                {{ $m->quantity }}
                            </td>

                            <!-- Utilizador que efetuou o movimento -->
                            <td class="text-muted">
                                <div class="fw-semibold text-body">
                                    {{ $m->user?->name ?? '—' }}
                                </div>
                                <div class="small text-muted">
                                    {{ $m->user?->email ?? '' }}
                                </div>
                            </td>

                            <!-- Data e hora do movimento -->
                            <td class="text-muted">
                                {{ optional($m->created_at)->format('d/m/Y H:i') }}
                            </td>

                            <!-- Motivo do movimento (se existir) -->
                            <td class="text-muted">
                                {{ $m->reason ?: '—' }}
                            </td>
                        </tr>
                    @empty
                        <!-- Mensagem quando não existem movimentos -->
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <div class="mb-2"><i class="bi bi-inbox fs-2"></i></div>
                                Sem movimentos registados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
