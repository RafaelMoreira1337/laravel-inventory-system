<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Função responsável pelo login do utilizador
    public function login(Request $request)
    {
        // Validação dos dados recebidos na requisição
        $request->validate([
            'email' => 'required|email',      // O email é obrigatório e deve estar num formato válido
            'password' => 'required',         // A palavra-passe é obrigatória
        ]);

        // Tentativa de autenticação com email e palavra-passe
        if (!Auth::attempt($request->only('email', 'password'))) {
            // Caso as credenciais estejam erradas, devolve erro 401 (não autorizado)
            return response()->json([
                'message' => 'Credenciais inválidas'
            ], 401);
        }

        // Obtém o utilizador autenticado
        $user = $request->user();

        // Cria um token de acesso para a API
        $token = $user->createToken('api-token')->plainTextToken;

        // Devolve o token e os dados do utilizador
        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

    // Função responsável pelo logout do utilizador
    public function logout(Request $request)
    {
        // Remove o token atual do utilizador autenticado
        $request->user()->currentAccessToken()->delete();

        // Resposta de sucesso
        return response()->json([
            'message' => 'Logout efetuado com sucesso'
        ]);
    }
}
