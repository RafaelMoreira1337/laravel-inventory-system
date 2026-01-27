@extends('layouts.app')

@section('title', 'Editar categoria')

@section('content')
    <h1 class="h3 mb-3">Editar categoria</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('categories.update', $category) }}" class="card">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">Atualizar</button>
                <a class="btn btn-outline-secondary" href="{{ route('categories.index') }}">Voltar</a>
            </div>
        </div>
    </form>
@endsection
