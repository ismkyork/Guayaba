<?php

namespace App\Notifications;

use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class AdminSupportTicketNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Recibe el ticket creado e identifica si el usuario cuenta con soporte prioritario Pro.
     */
    public function __construct(
        public SupportTicket $ticket,
        public bool $isProPriority = false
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
     * Construye la representación en array indicando que requiere acción de soporte.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $translationKey = $this->isProPriority
            ? 'messages.notifications.admin_support_ticket_pro'
            : 'messages.notifications.admin_support_ticket';

        return [
            'type'            => 'admin_support_ticket',
            'title'           => __("{$translationKey}.title"),
            'message'         => __("{$translationKey}.message", [
                'ticket_id' => $this->ticket->id,
                'subject'   => $this->ticket->subject,
            ]),
            'action_required' => true,
            'payload'         => [
                'ticket_id'       => $this->ticket->id,
                'is_pro_priority' => $this->isProPriority,
            ],
            'actions'         => [
                // Dirigimos al administrador a la bandeja de soporte para atender el caso
                'view_url' => route('admin.support'),
            ],
        ];
    }
}