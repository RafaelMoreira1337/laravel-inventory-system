<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    // Traits usados pelo modelo User
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Atributos que podem ser preenchidos em massa (mass assignment)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',     // Nome do utilizador
        'email',    // Email do utilizador
        'password', // Password (armazenada de forma cifrada)
    ];

    /**
     * Atributos que devem ser ocultados quando o modelo é serializado (ex: JSON)
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',       // Não expõe a password
        'remember_token', // Não expõe o token de sessão
    ];

    /**
     * Conversão automática de tipos de dados (casts)
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime', // Converte para data/hora
        'password' => 'hashed',            // Garante que a password é guardada como hash
    ];
}
