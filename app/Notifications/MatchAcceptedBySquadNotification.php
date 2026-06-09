<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Squad;
use App\Models\Project;

class MatchAcceptedBySquadNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $squad;
    public $project;

    /**
     * Create a new notification instance.
     */
    public function __construct(Squad $squad, Project $project)
    {
        $this->squad = $squad;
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
            'type' => 'invitation_accepted',
            'title' => '¡Squad Aceptó el Proyecto!',
            'message' => __('messages.notifications.invitation_accepted', ['squad' => $this->squad->name]),
            'squad_id' => $this->squad->id,
            'project_id' => $this->project->id,
            'action_url' => route('client.projects', [], false)            
        ];
    }
}
