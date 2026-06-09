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
            //Datos del usuario y rol para validaciones
            'auth' => [
                'user' => $request->user(),
                'role' => $request->user() && $request->user()->role ? $request->user()->role->name : null,
            ],
            // Mensajes flash
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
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
