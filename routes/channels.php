<?php
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Broadcast;
use App\Models\ProjectMatch;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('project-match.{id}', function ($user, $id) {
    $match = ProjectMatch::with(['project', 'squad'])->find($id);

    if (!$match) {
        return false;
    }

    $isClient = $match->project && $match->project->user_id === $user->id;
    $isDeveloper = $match->squad && $match->squad->user_id === $user->id;

    return $isClient || $isDeveloper;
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
