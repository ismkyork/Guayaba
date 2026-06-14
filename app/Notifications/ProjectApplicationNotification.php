<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\Squad;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectApplicationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Project $project, public Squad $squad)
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
            'type'       => 'project_apply',
            'title'      => __('messages.notifications.project_apply.title'),
            'message'    => __('messages.notifications.project_apply.message', [
                'squad'   => $this->squad->squad_name,
                'project' => $this->project->title
            ]),
            'project_id' => $this->project->id,
            'squad_id'   => $this->squad->id,
            'action_url' => route('client.dashboard', [], false)
        ];
    }
}
