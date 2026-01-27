@extends('layouts.app')

@section('title', 'Movimento de stock')

@section('content')
    <h1 class="h3 mb-3">Movimento de stock</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('stock-movements.store') }}" class="card">
        @csrf
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Produto</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">-- escolher produto --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->name }} (stock: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tipo de movimento</label>
                    <select name="type" class="form-select" required>
                        <option value="in">Entrada</option>
                        <option value="out">Saída</option>
                        <option value="adjust">Ajuste</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Quantidade</label>
                    <input type="number" name="quantity" min="1" class="form-control" required>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Motivo</label>
                    <input type="text" name="reason" class="form-control" placeholder="Ex: compra, venda, correção">
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button class="btn btn-primary" type="submit">Registar movimento</button>
                <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">Voltar</a>
            </div>
        </div>
    </form>
@endsection
