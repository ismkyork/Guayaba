<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class AdminProSubscriptionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Recibe los datos de la entidad suscrita (Cliente o Squad) y la referencia de pago.
     */
    public function __construct(
        public string $entityName,
        public string $entityType,
        public string $reference,
        public ?int $entityId = null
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
     * Construye la estructura estandarizada de la notificación para el panel de administración.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $params = $this->entityId ? ['highlight' => $this->entityId] : [];
        $viewRoute = $this->entityType === 'squad'
            ? route('admin.squads', $params)
            : route('admin.users', $params);

        return [
            'type'            => 'admin_pro_subscription',
            'title'           => __('messages.notifications.admin_pro_subscription.title'),
            'message'         => __('messages.notifications.admin_pro_subscription.message', [
                'entity'    => $this->entityName,
                'reference' => $this->reference,
            ]),
            'action_required' => true,
            'payload'         => [
                'entity_id'   => $this->entityId,
                'entity_name' => $this->entityName,
                'entity_type' => $this->entityType,
                'reference'   => $this->reference,
            ],
            'actions'         => [
                // Redirigimos al listado correspondiente de usuarios o squads en el panel de admin
                'view_url' => $viewRoute,
            ],
        ];
    }
}