<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class NotificationController extends Controller
{
    // Muestra la vista principal de notificaciones
    public function index()
    {
        // Más adelante aquí pondremos: $notifications = auth()->user()->notifications;
        
        // Por ahora enviamos nuestros datos de prueba desde el backend
        $mockNotifications = [
            [
                'id' => '1',
                'type' => 'squad_invite',
                'title' => 'Nueva Invitación a Squad',
                'message' => 'Has sido invitado a unirte a "Los Titanes del Código".',
                'created_at' => 'Hace 5 minutos',
                'read_at' => null, // null = No leída (Saldrá en rojo)
                'action_url' => '/squads'
            ],
            [
                'id' => '2',
                'type' => 'system_alert',
                'title' => 'Perfil Verificado (KYC)',
                'message' => 'Tu identidad ha sido verificada exitosamente. Ya puedes aplicar a proyectos.',
                'created_at' => 'Hace 2 horas',
                'read_at' => '2026-06-07 14:00:00', // con fecha = Ya leída (Saldrá en blanco)
                'action_url' => '/profile'
            ]
        ];

        return Inertia::render('Notifications/Index', [
            'notifications' => $mockNotifications
        ]);
    }

    // Función para el botón de "Marcar todas como leídas"
    public function markAllRead(Request $request)
    {
        // Más adelante aquí pondremos: $request->user()->unreadNotifications->markAsRead();
        
        return back()->with('success', 'Todas las notificaciones marcadas como leídas.');
    }
}