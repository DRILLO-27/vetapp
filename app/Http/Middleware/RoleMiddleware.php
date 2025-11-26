<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Si no hay usuario autenticado, dejamos que Laravel/Fortify redirija automáticamente
        if (!$request->user()) {
            abort(403, 'No autorizado'); // opcional: puedes usar abort(401) si prefieres
        }

        // Verificar si el usuario tiene alguno de los roles permitidos
        foreach ($roles as $role) {
            if ($request->user()->hasRole($role)) {
                return $next($request);
            }
        }

        // Usuario autenticado pero sin rol permitido
        abort(403, 'No autorizado');
    }
}
