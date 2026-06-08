<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class MatchAcceptedNotification extends Notification implements ShouldQueue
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
            'type' => 'match_accepted',
            'title' => __('messages.notifications.match_accepted.title'),
            'message' => __('messages.notifications.match_accepted.message', [
                'client' => $this->project->client->company_name ?? 'La empresa',
                'project'=> $this->project->title
            ]),
            'project_id'=> $this->project->id,
            'action_url'=> '/dev/dashboard',
        ];
    }
}
