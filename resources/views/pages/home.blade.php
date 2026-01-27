@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="p-4 bg-light rounded-3">
        <h1 class="mb-2">Sistema de Inventário</h1>
        <p class="text-muted mb-4">Bootstrap + jQuery + Laravel ✅</p>

        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-primary" href="{{ route('products.index') }}">Ver produtos</a>
            <a class="btn btn-outline-primary" href="{{ route('categories.index') }}">Ver categorias</a>
            <a class="btn btn-outline-secondary" href="{{ route('stock-movements.create') }}">Registar movimento</a>
        </div>
    </div>
@endsection
