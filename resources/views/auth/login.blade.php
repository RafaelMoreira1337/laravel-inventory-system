@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <!-- Cartão central com fundo branco e sombra -->
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm"
             style="border:1px solid rgba(0,0,0,.075);">

            <!-- Título e descrição da página -->
            <div class="text-muted small mb-1">Conta</div>
            <h1 class="h4 fw-semibold mb-2">Entrar</h1>
            <p class="text-muted mb-4">Autentica-te para aceder ao sistema.</p>

            <!-- Mostra os erros de validação, se existirem -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li> <!-- Mensagem de erro individual -->
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Formulário de login -->
            <form method="POST" action="{{ route('login') }}">
                @csrf <!-- Token de segurança CSRF -->

                <!-- Campo do email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}" 
                           class="form-control"
                           required autofocus>
                </div>

                <!-- Campo da password -->
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           required>
                </div>

                <!-- Botão de submissão -->
                <button class="btn btn-primary w-100" type="submit">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Entrar
                </button>

                <!-- Link para a página de registo -->
                <div class="text-center mt-3">
                    <a class="text-decoration-none" href="{{ route('register') }}">
                        Ainda não tens conta? Criar conta
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
