<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class WebAuthController extends Controller
{
    // Mostra a página de login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Mostra a página de registo
    public function showRegister()
    {
        return view('auth.register');
    }

    // Cria a conta de utilizador e faz login automaticamente
    public function register(Request $request)
    {
        // Valida os dados do formulário de registo
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],                  // Nome obrigatório
            'email' => ['required', 'email', 'max:255', 'unique:users,email'], // Email único
            'password' => ['required', 'min:8', 'confirmed'],             // Password min 8 e confirmada
        ]);

        // Cria o utilizador com a password cifrada (hash)
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Autentica o utilizador imediatamente após o registo
        Auth::login($user);

        // Regenera a sessão para segurança (previne fixation)
        $request->session()->regenerate();

        // Redireciona para a home com mensagem de sucesso
        return redirect()->route('home')
            ->with('success', 'Conta criada e login efetuado!');
    }

    // Faz login com as credenciais fornecidas
    public function login(Request $request)
    {
        // Valida os dados do formulário de login
        $credentials = $request->validate([
            'email' => ['required', 'email'],     // Email obrigatório e válido
            'password' => ['required'],           // Password obrigatória
        ]);

        // Tenta autenticar (com opção "remember" se existir no formulário)
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            // Se falhar, volta ao formulário com os dados e mostra erro
            return back()
                ->withInput()
                ->withErrors(['email' => 'Credenciais inválidas.']);
        }

        // Regenera a sessão após login para segurança
        $request->session()->regenerate();

        // Redireciona para a página pretendida (ou home) com mensagem de sucesso
        return redirect()->intended(route('home'))
            ->with('success', 'Login efetuado com sucesso!');
    }

    // Termina a sessão do utilizador (logout)
    public function logout(Request $request)
    {
        // Faz logout do utilizador autenticado
        Auth::logout();

        // Invalida a sessão atual
        $request->session()->invalidate();

        // Regenera o token CSRF
        $request->session()->regenerateToken();

        // Redireciona para a home com mensagem de sucesso
        return redirect()->route('home')
            ->with('success', 'Logout efetuado!');
    }
}
