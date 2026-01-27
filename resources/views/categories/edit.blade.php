@extends('layouts.app')

@section('title', 'Editar categoria')

@section('content')
    <!-- Título da página -->
    <h1 class="h3 mb-3">Editar categoria</h1>

    <!-- Mostra mensagens de erro de validação, se existirem -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li> <!-- Mensagem de erro individual -->
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulário para atualizar a categoria -->
    <form method="POST" action="{{ route('categories.update', $category) }}" class="card">
        @csrf <!-- Token CSRF para segurança -->
        @method('PUT') <!-- Define o método HTTP como PUT (edição) -->

        <div class="card-body">
            <!-- Campo do nome da categoria -->
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $category->name) }}" 
                       class="form-control"
                       required>
            </div>

            <!-- Botões de ação -->
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    Atualizar
                </button>

                <!-- Voltar à lista de categorias -->
                <a class="btn btn-outline-secondary" href="{{ route('categories.index') }}">
                    Voltar
                </a>
            </div>
        </div>
    </form>
@endsection
