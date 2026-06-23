<?php
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('support-ticket.{ticketId}', function ($user, $ticketId) {
    $ticket = SupportTicket::find($ticketId);
    
    // Si el ticket no existe, rechazar conexión
    if (!$ticket) {
        return false;
    }

    // Permitir si el usuario es el dueño del ticket o si es un administrador
    return (int) $user->id === (int) $ticket->user_id || $user->hasRole('admin');
});
