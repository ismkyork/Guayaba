<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Squad;

class SquadMemberExpelledNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Squad $squad)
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
            'type' => 'squad_member_expelled',
            'title' => __('messages.notifications.squad_member_expelled.title'),
            'message' => __('messages.notifications.squad_member_expelled.message', [
                'squad' => $this->squad->squad_name
            ]),
            'action_required' => false,
            'payload' => [
                'squad_id' => $this->squad->id,
            ],
            'actions' => []
        ];
    }
}
