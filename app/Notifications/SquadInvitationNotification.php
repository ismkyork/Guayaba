<?php

namespace App\Notifications;

use App\Models\Squad;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class SquadInvitationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    // 1. AÑADIMOS EL TERCER PARÁMETRO ($token) AL CONSTRUCTOR:
    public function __construct(public Squad $squad, public User $inviter, public string $token)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'squad_invitation',
            'title' => __('messages.notifications.squad_invitation.title'),
            'message' => __('messages.notifications.squad_invitation.message', [
                'inviter' => $this->inviter->name,
                'squad' => $this->squad->squad_name
            ]),
            'action_required' => true,
            
            'payload' => [
                'squad_id'   => $this->squad->id,
                'inviter_id' => $this->inviter->id,
            ],
            'actions'         => [
                // =========================================================
                // 2. ESTA ES LA LÍNEA CURADA APUNTANDO AL GET REAL:
                // =========================================================
                'accept_url' => route('squads.invitation.accept', $this->token), 

                'reject_url' => route('squads.invitation.reject', $this->squad->id),
                'view_url'   => route('squads.show', $this->squad->id),
            ]
        ];
    }
}