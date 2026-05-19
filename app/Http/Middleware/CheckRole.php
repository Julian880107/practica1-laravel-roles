<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Verifica si el usuario inició sesión
        if (!auth()->check()) {
            abort(403, 'No autorizado');
        }

        // Verifica si tiene el rol requerido
        if (!auth()->user()->hasRole($role)) {
            abort(403, 'Acceso denegado');
        }

        return $next($request);
    }
}