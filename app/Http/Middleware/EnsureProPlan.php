<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProPlan
{
    /**
     * Verifica que el usuario autenticado (Cliente o Líder de Squad) cuente con el Plan Pro vigente.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Verificamos si es un cliente Pro o un Squad Pro
        $isClientPro = $user?->clientProfile?->isPro() ?? false;
        $isSquadPro = $user?->ledSquad?->isPro() ?? false;

        if (!$isClientPro && !$isSquadPro) {
            // Si la petición proviene de una API/Axios (Vue)
            if ($request->expectsJson()) {
                $message = __('messages.pro_middleware.api_forbidden');

                return response()->json([
                    'success'       => false,
                    'needs_upgrade' => true,
                    'error'         => $message,
                    'message'       => $message,
                ], 403);
            }

            return redirect()->route('client.pricing')
                ->with('error', __('messages.pro_middleware.web_forbidden'));
        }

        return $next($request);
    }
}