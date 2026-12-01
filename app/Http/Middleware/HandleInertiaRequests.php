<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            // Hereda las variables compartidas de la clase padre
            ...parent::share($request),
            
            // Datos del usuario, rol y sus proyectos disponibles
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'last_name' => $request->user()->last_name,
                    'email' => $request->user()->email,
                    'role_id' => $request->user()->role_id,
                    'role' => $request->user()->role,
                    
                    // Lógica corregida para Client y Developer
                    'is_pro' => (function() use ($request) {
                        $user = $request->user();
                        
                        // Si es Cliente
                        if ($user->role_id === 2 && $user->clientProfile) {
                            return $user->clientProfile->isPro();
                        }
                        
                        // Si es Developer
                        if ($user->role_id === 3) {
                            // Buscamos el squad donde es líder, o el primero al que pertenece como miembro
                            $squad = $user->ledSquad ?? $user->squads()->first();
                            return $squad ? $squad->isPro() : false;
                        }
                        
                        // Admin no tiene plan Pro (no le importa)
                        return false;
                    })(),
                ] : null,
            ],

            // Mensajes flash
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'upgrade_required' => fn () => $request->session()->get('upgrade_required'),
            ],          
            
            // Notificaciones en el menú superior
            'notifications' => function () use ($request) {
                return $request->user() 
                    ? $request->user()->notifications()->latest()->limit(10)->get() 
                    : [];
            },
            
            // Contador de notificaciones no leídas
            'unreadNotificationsCount' => fn () => $request->user() 
                    ? $request->user()->unreadNotifications()->count() 
                    : 0,
        ];
    }
}