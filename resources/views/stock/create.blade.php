@extends('layouts.app')

@section('title', 'Movimento de stock')

@section('content')
    <!-- Cabeçalho da página -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Movimento de stock</h1>
            <div class="text-muted">Regista entradas, saídas e ajustes com histórico</div>
        </div>

        <!-- Botão para voltar à lista de produtos -->
        <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">
            <i class="bi bi-arrow-left me-1"></i> Voltar aos produtos
        </a>
    </div>

    <!-- Mostra erros de validação, se existirem -->
    @if ($errors->any())
        <div class="alert alert-danger d-flex align-items-start">
            <i class="bi bi-exclamation-triangle me-2 mt-1"></i>
            <div>
                <div class="fw-semibold mb-1">Há erros no formulário</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li> <!-- Mensagem de erro individual -->
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Cartão do formulário -->
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <!-- Formulário para registar um movimento de stock -->
            <form method="POST" action="{{ route('stock-movements.store') }}">
                @csrf <!-- Token CSRF para segurança -->

                <div class="row g-3">

                    <!-- Seleção do produto -->
                    <div class="col-lg-6">
                        <label class="form-label">Produto</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- escolher produto --</option>

                            <!-- Lista de produtos disponíveis -->
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                    @selected(old('product_id') == $product->id)>
                                    {{ $product->name }} (stock: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">
                            Seleciona o produto para atualizar o stock.
                        </div>
                    </div>

                    <!-- Tipo de movimento -->
                    <div class="col-lg-6">
                        <label class="form-label">Tipo de movimento</label>
                        <select name="type" class="form-select" required>
                            <option value="in" @selected(old('type') === 'in')>Entrada</option>
                            <option value="out" @selected(old('type') === 'out')>Saída</option>
                            <option value="adjust" @selected(old('type') === 'adjust')>Ajuste</option>
                        </select>
                        <div class="form-text">
                            Entrada soma, Saída subtrai, Ajuste define o valor final.
                        </div>
                    </div>

                    <!-- Quantidade -->
                    <div class="col-lg-4">
                        <label class="form-label">Quantidade</label>
                        <input type="number"
                               name="quantity"
                               min="1"
                               value="{{ old('quantity') }}"
                               class="form-control"
                               required>
                        <div class="form-text">
                            Para “Ajuste”, esta quantidade passa a ser o stock final.
                        </div>
                    </div>

                    <!-- Motivo (opcional) -->
                    <div class="col-lg-8">
                        <label class="form-label">Motivo</label>
                        <input type="text"
                               name="reason"
                               value="{{ old('reason') }}"
                               class="form-control"
                               placeholder="Ex: compra, venda, correção">
                    </div>
                </div>

                <!-- Botões de ação -->
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-check2-circle me-1"></i> Registar movimento
                    </button>

                    <!-- Cancelar e voltar aos produtos -->
                    <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
