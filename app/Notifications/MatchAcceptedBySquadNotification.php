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


    /**
     * Create a new notification instance.
     */
    public function __construct(public Squad $squad, public Project $project)
    {
       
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
            'title' => __('messages.notifications.invitation_accepted.title'),
            'message' => __('messages.notifications.invitation_accepted.message', ['squad' => $this->squad->squad_name]),
            'action_required' => false,
            'payload' => [
                'squad_id' => $this->squad->id,
                'project_id' => $this->project->id,
            ],
            'actions' => [
                'view_url' => route('projects.show', $this->project->id), 
            ]           
        ];
    }
}
