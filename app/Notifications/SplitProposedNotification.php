<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\ProjectMatch;
use App\Models\Squad;
use Illuminate\Notifications\Notification;

class SplitProposedNotification extends Notification
{
    public function __construct(
        public Squad $squad,
        public Project $project,
        public ProjectMatch $match,
        public float $percentage
    ) {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $formattedPercentage = rtrim(rtrim(number_format($this->percentage, 2, '.', ''), '0'), '.');

        return [
            'type'            => 'split_proposed',
            'title'           => 'Porcentaje de ganancias asignado',
            'message'         => "El líder de {$this->squad->squad_name} te asignó el {$formattedPercentage}% en \"{$this->project->title}\". Entra a la sala de negociación para aceptar tu parte.",
            'action_required' => true,
            'payload'         => [
                'project_id' => $this->project->id,
                'match_id'   => $this->match->id,
                'percentage' => $this->percentage,
            ],
            'actions'         => [
                'chat_url' => route('chat.view', $this->match->id),
            ],
        ];
    }
}