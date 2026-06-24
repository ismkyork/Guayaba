<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProPlan
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Verificamos si es un cliente Pro o un Squad Pro
        $isClientPro = $user->clientProfile && $user->clientProfile->plan_type === 'pro';
        $isSquadPro = $user->ledSquad && $user->ledSquad->plan_type === 'pro';

        if (!$isClientPro && !$isSquadPro) {
            // Si la petición es de una API/Axios (Vue)
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'needs_upgrade' => true,
                    'message' => 'Esta función es exclusiva del plan Pro. ¡Actualiza tu cuenta para desbloquearla!'
                ], 403);
            }

            // Si es una navegación normal de Inertia
            return redirect()->route('planes.index')
                ->with('error', 'Debes ser usuario Pro para acceder a esta función.');
        }

        return $next($request);
    }
}