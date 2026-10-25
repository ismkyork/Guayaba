<?php
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Broadcast;
use App\Models\ProjectMatch;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('project-match.{id}', function ($user, $id) {
    $match = ProjectMatch::find($id);

    return $match && $match->isParticipant($user);
});

Broadcast::channel('support-ticket.{ticketId}', function ($user, $ticketId) {
    $ticket = SupportTicket::find($ticketId);
    
    if (!$ticket) {
        return false;
    }

    return (int) $user->id === (int) $ticket->user_id || $user->hasRole('admin');
});
