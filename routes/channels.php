<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('support.ticket.{ticketId}', function ($user, $ticketId) {
    $ticket = \App\Models\SupportTicket::find($ticketId);
    if (!$ticket) {
        return false;
    }
    // Permite al usuario dueño del ticket o a los administradores
    return (int) $user->id === (int) $ticket->user_id || $user->hasRole('admin');
});
