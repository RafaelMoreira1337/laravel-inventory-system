@extends('layouts.app')

@section('title', 'Editar produto')

@section('content')
    <!-- Título da página -->
    <h1 class="h3 mb-3">Editar produto</h1>

    <!-- Mostra erros de validação, se existirem -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li> <!-- Mensagem de erro individual -->
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulário para atualizar o produto -->
    <form method="POST" action="{{ route('products.update', $product) }}" class="card">
        @csrf <!-- Token CSRF para segurança -->
        @method('PUT') <!-- Define o método HTTP como PUT (edição) -->

        <div class="card-body">
            <div class="row g-3">

                <!-- Campo SKU -->
                <div class="col-md-4">
                    <label class="form-label">SKU</label>
                    <input type="text"
                           name="sku"
                           value="{{ old('sku', $product->sku) }}" 
                           class="form-control"
                           required>
                </div>

                <!-- Campo Nome -->
                <div class="col-md-8">
                    <label class="form-label">Nome</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $product->name) }}" 
                           class="form-control"
                           required>
                </div>

                <!-- Select de Categoria -->
                <div class="col-md-6">
                    <label class="form-label">Categoria</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $product->category_id) == $category->id)> <!-- Mantém seleção -->
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Campo Preço -->
                <div class="col-md-3">
                    <label class="form-label">Preço</label>
                    <input type="number"
                           step="0.01"
                           min="0"
                           name="price"
                           value="{{ old('price', $product->price) }}" 
                           required>
                </div>

                <!-- Campo Stock -->
                <div class="col-md-3">
                    <label class="form-label">Stock</label>
                    <input type="number"
                           min="0"
                           name="stock"
                           value="{{ old('stock', $product->stock) }}" 
                           class="form-control"
                           required>
                </div>

                <!-- Campo Descrição -->
                <div class="col-12">
                    <label class="form-label">Descrição</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description', $product->description) }}</textarea> <!-- Mantém texto antigo ou o atual -->
                </div>
            </div>

            <!-- Botões de ação -->
            <div class="d-flex gap-2 mt-3">
                <button class="btn btn-primary" type="submit">
                    Atualizar
                </button>

                <!-- Voltar à listagem de produtos -->
                <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">
                    Voltar
                </a>
            </div>
        </div>
    </form>
@endsection
