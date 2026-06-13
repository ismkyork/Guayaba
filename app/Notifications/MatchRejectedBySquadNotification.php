<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class MatchRejectedBySquadNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $squad;
    public $project;

    /**
     * Create a new notification instance.
     */
    public function __construct(Squad $squad, Project $project)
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
            'type' => 'invitation_rejected',
            'squad_id' => $this->squad->id,
            'project_id' => $this->project->id,
            'message' => __('messages.notifications.invitation_rejected', ['squad' => $this->squad->name]),
        ];
    }
}
