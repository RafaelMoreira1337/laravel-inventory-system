@extends('layouts.app')

@section('title', 'Nova categoria')

@section('content')
    <!-- Título da página -->
    <h1 class="h3 mb-3">Nova categoria</h1>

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

    <!-- Formulário para criar uma nova categoria -->
    <form method="POST" action="{{ route('categories.store') }}" class="card">
        @csrf <!-- Token CSRF para segurança -->

        <div class="card-body">
            <!-- Campo do nome da categoria -->
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}" 
                       class="form-control"
                       required>
            </div>

            <!-- Botões de ação -->
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">
                    Guardar
                </button>

                <!-- Voltar à lista de categorias -->
                <a class="btn btn-outline-secondary" href="{{ route('categories.index') }}">
                    Voltar
                </a>
            </div>
        </div>
    </form>
@endsection
