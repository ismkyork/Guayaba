<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\Squad;
use App\Models\ProjectMatch;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectApplicationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    

    /**
     * Create a new notification instance.
     */
    public function __construct(public Project $project, public Squad $squad, public ProjectMatch $match)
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
            'type' => 'project_apply',
            'title'  => __('messages.notifications.project_apply.title'),
            'message'  => __('messages.notifications.project_apply.message', [
                'squad' => $this->squad->squad_name,
                'project' => $this->project->title
            ]),
            'action_required' => true,
            'payload' => [ 
                'project_id' => $this->project->id,
                'squad_id' => $this->squad->id,
                'match_id' => $this->match->id,
            ],
            'actions' => [ 
                'accept_url' => route('matches.accept', $this->match->id),
                'reject_url' => route('matches.reject', $this->match->id),
                'view_url' => route('projects.show', $this->project->id),
            ]
        ];
    }
}
