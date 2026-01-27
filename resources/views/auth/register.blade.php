@extends('layouts.app')

@section('title', 'Registar')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <!-- Cartão central com fundo branco, cantos arredondados e sombra -->
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm"
             style="border:1px solid rgba(0,0,0,.075);">

            <!-- Título e descrição -->
            <div class="text-muted small mb-1">Conta</div>
            <h1 class="h4 fw-semibold mb-2">Criar utilizador</h1>
            <p class="text-muted mb-4">Cria uma conta para aceder ao sistema.</p>

            <!-- Mostra mensagens de erro, se existirem -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li> <!-- Mensagem de erro individual -->
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Formulário de registo -->
            <form method="POST" action="{{ route('register') }}">
                @csrf <!-- Token CSRF para segurança -->

                <!-- Campo do nome -->
                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}" 
                           class="form-control"
                           required>
                </div>

                <!-- Campo do email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}" 
                           class="form-control"
                           required>
                </div>

                <!-- Campo da password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           required>
                    <!-- Texto de ajuda -->
                    <div class="form-text">Mínimo 8 caracteres.</div>
                </div>

                <!-- Campo de confirmação da password -->
                <div class="mb-4">
                    <label class="form-label">Confirmar password</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           required>
                </div>

                <!-- Botão de submissão -->
                <button class="btn btn-primary w-100" type="submit">
                    <i class="bi bi-person-plus me-1"></i> Criar conta
                </button>

                <!-- Link para a página de login -->
                <div class="text-center mt-3">
                    <a class="text-decoration-none" href="{{ route('login') }}">
                        Já tens conta? Entrar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
