@extends('layouts.app')

@section('title', 'Categorias')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <!-- Título e subtítulo da página -->
        <h1 class="h3 mb-1">Categorias</h1>
        <div class="text-muted">Organiza o catálogo por categoria</div>
    </div>

    <!-- Botão para criar nova categoria -->
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Nova categoria
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <!-- Tabela de listagem de categorias -->
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-muted">
                        <th style="width: 90px;">ID</th>
                        <th>Nome</th>
                        <th style="width: 140px;" class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Ciclo para percorrer todas as categorias -->
                    @forelse($categories as $category)
                        <tr>
                            <!-- ID da categoria -->
                            <td class="fw-semibold">{{ $category->id }}</td>

                            <!-- Nome da categoria -->
                            <td>
                                <span class="badge text-bg-light border">
                                    <i class="bi bi-tag me-1"></i> {{ $category->name }}
                                </span>
                            </td>

                            {{-- Coluna das ações (editar e apagar) --}}
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">

                                    <!-- Botão para editar categoria -->
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="action-chip action-edit"
                                       title="Editar categoria">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <!-- Formulário para apagar categoria -->
                                    <form action="{{ route('categories.destroy', $category) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Tem a certeza que quer apagar?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-chip action-del"
                                                title="Apagar categoria">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <!-- Mensagem apresentada quando não existem categorias -->
                        <tr>
                            <td colspan="3" class="text-center text-muted py-5">
                                <div class="mb-2">
                                    <i class="bi bi-inbox fs-2"></i>
                                </div>
                                Sem categorias ainda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- CSS dos botões de ação (chips) --}}
<style>
    /* Estilo base dos chips de ação */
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

    /* Efeito hover nos chips */
    .action-chip:hover{
        transform: translateY(-1px);
        background: #fff;
        box-shadow: 0 .6rem 1.2rem rgba(0,0,0,.10);
    }

    /* Cor vermelha no ícone quando é botão de apagar */
    .action-del:hover i{ 
        color: var(--bs-danger); 
    }

    /* Remove estilos padrão de botões dentro dos chips */
    .action-chip button{
        all: unset;
    }
</style>
@endsection
