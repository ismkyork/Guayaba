<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class MatchRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Project $project)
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
            'type'=> 'match_rejected',
            'title'=> __('messages.notifications.match_rejected.title'),
            'message'=> __('messages.notifications.match_rejected.message', [
                'project'=> $this->project->title
            ]),
            'action_required' => false,
            'payload' => [
                'project_id'=> $this->project->id,
            ],
            
            'actions' => [
                'view_url' => route('projects.show', $this->project->id),
            ]
        ];
    }
}
