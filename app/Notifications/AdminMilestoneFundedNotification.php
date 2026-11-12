<?php

namespace App\Notifications;

use App\Models\Milestone;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class AdminMilestoneFundedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Recibe la instancia del hito que acaba de ser fondeado en garantía.
     */
    public function __construct(
        public Milestone $milestone,
        public string $transactionId
    ) {
        //
    }

    /**
     * Define el canal de almacenamiento en la base de datos.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Construye la representación en array de la notificación financiera.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $projectTitle = $this->milestone->project?->title ?? 'Proyecto #' . $this->milestone->project_id;
        return [
            'type'            => 'admin_milestone_funded',
            'title'           => __('messages.notifications.admin_milestone_funded.title', [
                'project' => $projectTitle,
            ]),
            'message'         => __('messages.notifications.admin_milestone_funded.message', [
                'amount'    => number_format((float) $this->milestone->amount, 2),
                'milestone' => $this->milestone->title,
                'project'   => $projectTitle,
            ]),
            'action_required' => true,
            'payload'         => [
                'milestone_id'   => $this->milestone->id,
                'project_id'     => $this->milestone->project_id,
                'project_title'  => $projectTitle,
                'amount'         => $this->milestone->amount,
                'transaction_id' => $this->transactionId,
            ],
            'actions'         => [
                // Enviamos al administrador al listado de proyectos resaltando el ID del proyecto
                'view_url' => route('admin.projects', ['highlight' => $this->milestone->project_id]),
            ],
        ];
    }
}