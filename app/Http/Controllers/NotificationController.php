<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;


class NotificationController extends Controller
{
    // Muestra la lista real de notificaciones desde la DB
    public function index(Request $request): Response
    {
        $user = $request->user();

        // LA ESCOBA DE 24 HORAS:
        $user->notifications()
            ->where('updated_at', '<', now()->subHours(24))
            ->delete();

        return Inertia::render('Notifications/Index', [
            'notifications' => $request->user()->notifications()->latest()->get()
        ]);
    }

    // Marca todas las notificaciones como leídas en la BDD
    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();
        
        return back()->with('success', __('messages.notifications.all_read'));
    }

    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return back();
    }
}