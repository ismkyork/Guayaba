<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Project;
use App\Models\ProjectMatch;

class SquadInvitedByClientNotification extends Notification implements ShouldQueue
{
    use Queueable;
   
    /**
     * Create a new notification instance.
     */
    public function __construct(public Project $project, public ProjectMatch $match)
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
            'type' => 'squad_invited',
            'title' => __('messages.notifications.squad_invited.title'), 
            'message' => __('messages.notifications.squad_invited.message', [
                'project' => $this->project->title
            ]),
            'action_required' => true,

            'payload'         => [
                'project_id' => $this->project->id,
                'match_id'   => $this->match->id,
            ],
            'actions'         => [
               
                'accept_url' => route('matches.acceptInvitation', $this->match->id),
                'reject_url' => route('matches.rejectInvitation', $this->match->id),
                
                'view_url'   => route('projects.show', $this->project->id),
            ]


        ];
        
    }
}
