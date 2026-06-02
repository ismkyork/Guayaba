<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Validar que esté logueado
        if (! $request->user()) {
            return redirect('/login');
        }

        // 2. Obtener el rol del usuario 
        $userRole = $request->user()->role->name ?? null;

        // 3. Verificar si el rol está en la lista de permitidos
        if (! in_array($userRole, $roles)) {
            abort(403, 'Acceso denegado. Tu rol actual no tiene permisos para esta sección.');
        }

        return $next($request);
    }
}