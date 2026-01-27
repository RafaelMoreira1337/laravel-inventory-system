@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <!-- Título e subtítulo da página -->
        <h1 class="h3 mb-1">Produtos</h1>
        <div class="text-muted">Gerir catálogo e stock atual</div>
    </div>

    <!-- Botões de ação (atalhos) -->
    <div class="d-flex gap-2">
        <a href="{{ route('stock-movements.create') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left-right me-1"></i> Movimento
        </a>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Novo produto
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <!-- Barra superior: pesquisa + total -->
        <div class="row g-2 align-items-center mb-3">
            <div class="col-md-6">
                <!-- Input de pesquisa -->
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input id="productSearch"
                           type="text"
                           class="form-control"
                           placeholder="Pesquisar por nome ou SKU...">
                </div>
            </div>

            <div class="col-md-6 text-md-end">
                <!-- Total de produtos visíveis (vai ser atualizado pelo JS) -->
                <span class="badge text-bg-light border">
                    Total: <span id="productCount">{{ $products->count() }}</span>
                </span>
            </div>
        </div>

        <!-- Tabela de produtos -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="productsTable">
                <thead>
                    <tr class="text-muted">
                        <th style="width: 90px;">ID</th>
                        <th>SKU</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th class="text-end">Preço</th>
                        <th class="text-end">Stock</th>
                        <th style="width: 140px;" class="text-end">Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- Lista de produtos -->
                    @forelse($products as $product)
                        <tr class="product-row">
                            <td class="fw-semibold">{{ $product->id }}</td>

                            <!-- SKU (usado também na pesquisa) -->
                            <td class="text-muted product-sku">{{ $product->sku }}</td>

                            <!-- Nome + descrição (nome usado também na pesquisa) -->
                            <td class="product-name">
                                <div class="fw-semibold">{{ $product->name }}</div>

                                @if($product->description)
                                    <div class="text-muted small text-truncate" style="max-width: 420px;">
                                        {{ $product->description }}
                                    </div>
                                @endif
                            </td>

                            <!-- Categoria -->
                            <td>
                                <span class="badge text-bg-light border">
                                    {{ $product->category?->name ?? '-' }}
                                </span>
                            </td>

                            <!-- Preço formatado -->
                            <td class="text-end">
                                {{ number_format($product->price, 2, ',', '.') }}
                            </td>

                            <!-- Stock com destaque (baixo stock <= 5) -->
                            <td class="text-end">
                                @if($product->stock <= 5)
                                    <span class="badge text-bg-warning">{{ $product->stock }}</span>
                                @else
                                    <span class="badge text-bg-success">{{ $product->stock }}</span>
                                @endif
                            </td>

                            {{-- Ações (chips): ver, editar e apagar --}}
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">

                                    <!-- Ver produto -->
                                    <a href="{{ route('products.show', $product) }}"
                                       class="action-chip action-view"
                                       title="Ver produto">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- Editar produto -->
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="action-chip action-edit"
                                       title="Editar produto">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <!-- Apagar produto -->
                                    <form action="{{ route('products.destroy', $product) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Tem a certeza que quer apagar?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-chip action-del"
                                                title="Apagar produto">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <!-- Estado vazio -->
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <div class="mb-2"><i class="bi bi-inbox fs-2"></i></div>
                                Sem produtos ainda.

                                <div class="mt-3">
                                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                                        <i class="bi bi-plus-lg me-1"></i> Criar primeiro produto
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- CSS dos chips de ação --}}
<style>
    /* Estilo base do chip */
    .action-chip{
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(0,0,0,.10);
        background: rgba(255,255,255,.85);
        transition: transform .12s ease, box-shadow .12s ease, background .12s ease;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
    }

    /* Hover do chip */
    .action-chip:hover{
        transform: translateY(-1px);
        background: #fff;
        box-shadow: 0 .6rem 1.2rem rgba(0,0,0,.10);
    }

    /* Cores dos ícones em hover */
    .action-view:hover i{ color: var(--bs-primary); }
    .action-del:hover i{ color: var(--bs-danger); }

    /* Remove estilos default caso haja botão dentro do chip */
    .action-chip button{
        all: unset;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Elementos do DOM (usa jQuery)
    const $input = $('#productSearch');
    const $rows  = $('#productsTable tbody .product-row');
    const $count = $('#productCount');

    // Normaliza texto para facilitar a pesquisa (minúsculas e sem espaços extra)
    function normalize(s) {
        return (s || '').toString().toLowerCase().trim();
    }

    // Filtra linhas conforme o texto digitado
    $input.on('input', function () {
        const q = normalize($input.val());
        let visible = 0;

        $rows.each(function () {
            const $r = $(this);

            // Conteúdo pesquisável: nome + sku
            const name = normalize($r.find('.product-name').text());
            const sku  = normalize($r.find('.product-sku').text());

            // Mostra a linha se fizer match (ou se pesquisa estiver vazia)
            const match = !q || name.includes(q) || sku.includes(q);

            $r.toggle(match);
            if (match) visible++;
        });

        // Atualiza o contador de itens visíveis
        $count.text(visible);
    });
});
</script>
@endsection
