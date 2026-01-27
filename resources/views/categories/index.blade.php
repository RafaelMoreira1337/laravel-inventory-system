@extends('layouts.app')

@section('title', 'Categorias')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Categorias</h1>
        <div class="text-muted">Organiza o catálogo por categoria</div>
    </div>

    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Nova categoria
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-muted">
                        <th style="width: 90px;">ID</th>
                        <th>Nome</th>
                        <th style="width: 140px;" class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td class="fw-semibold">{{ $category->id }}</td>
                            <td>
                                <span class="badge text-bg-light border">
                                    <i class="bi bi-tag me-1"></i> {{ $category->name }}
                                </span>
                            </td>

                            {{-- AÇÕES (CHIPS PREMIUM) --}}
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">

                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="action-chip action-edit"
                                       title="Editar categoria">
                                        <i class="bi bi-pencil"></i>
                                    </a>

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
                        <tr>
                            <td colspan="3" class="text-center text-muted py-5">
                                <div class="mb-2"><i class="bi bi-inbox fs-2"></i></div>
                                Sem categorias ainda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- CSS dos chips --}}
<style>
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
    .action-chip:hover{
        transform: translateY(-1px);
        background: #fff;
        box-shadow: 0 .6rem 1.2rem rgba(0,0,0,.10);
    }

    
    .action-del:hover i{ color: var(--bs-danger); }

    .action-chip button{
        all: unset;
    }
</style>
@endsection
