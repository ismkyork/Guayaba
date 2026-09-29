<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\Squad;
use App\Models\ProjectMatch;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class MatchAcceptedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    
    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Squad $squad,
        public Project $project,
        public ?ProjectMatch $match = null)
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
        // Si no se pasó el match en el constructor, lo buscamos
        $matchId = $this->match?->id ?? $this->squad->matches()
            ->where('project_id', $this->project->id)
            ->value('id');

        return [
            'type' => 'match_accepted',
            'title' => __('messages.notifications.match_accepted.title'),
            'message' => __('messages.notifications.match_accepted.message', [
                'client' => $this->project->client->company_name,
                'project'=> $this->project->title,
                'squad' => $this->squad->squad_name
            ]),
            'action_required' => true,
            'payload'=> [
                'project_id' => $this->project->id,
                'match_id' => $matchId,
            ],
            'actions' => [
                // Lo enviamos directo a los detalles del proyecto, no al dashboard
                'chat_url' => $matchId ? route('chat.view', $matchId) : null,
            ]
        ];
    }
}
