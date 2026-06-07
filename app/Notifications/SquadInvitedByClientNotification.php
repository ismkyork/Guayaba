<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Project;

class SquadInvitedByClientNotification extends Notification implements ShouldQueue
{
    use Queueable;
    public $project;
    /**
     * Create a new notification instance.
     */
    public function __construct(Project $project)
    {
        $this->project = $project;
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
            'type'       => 'invitation_rejected',
            'squad_id'   => $this->project->id,
            'project_id' => $this->project->title,
            'message'    => __('messages.notifications.squad_invited'),
        ];
    }
}
