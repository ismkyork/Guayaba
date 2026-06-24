<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Squad;
use App\Models\User;

class SquadInvitationAcceptedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Squad $squad, public User $user)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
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
            'type' => 'squad_invitation_accepted',
            'title' => __('messages.notifications.squad_invitation_accepted.title'),
            'message' => __('messages.notifications.squad_invitation_accepted.message', [
                'user' => $this->user->name,
                'squad' => $this->squad->squad_name
            ]),
            'action_required' => false,
            'payload' => [
                'squad_id' => $this->squad->id,
                'user_id' => $this->user->id,
            ],
            'actions' => [
                'view_squad_url' => route('squads.edit', $this->squad->id),
            ]
        ];
    }
}
