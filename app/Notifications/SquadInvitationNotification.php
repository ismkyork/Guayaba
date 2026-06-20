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

    /**
     *  Recibe el squad y el usuario que envía la invitación
     */
    public function __construct(public Squad $squad, public User $inviter)
    {
        //
    }

    /**
     * Actualiza la bdd
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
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
            
            'payload'         => [
                'squad_id'   => $this->squad->id,
                'inviter_id' => $this->inviter->id,
            ],
            'actions'         => [
                
                'accept_url' => route('squads.join'),
                'reject_url' => route('squads.invitation.reject', $this->squad->id),
                'view_url'   => route('squads.show', $this->squad->id),
            ]
        ];
    }
}
