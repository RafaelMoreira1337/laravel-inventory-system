<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo($request): ?string
{
    // Para chamadas de API, não redireciona (deixa retornar 401)
    if ($request->expectsJson()) {
        return null;
    }

    // Como não temos rotas web de login, também não redirecionamos
    return null;
}

}