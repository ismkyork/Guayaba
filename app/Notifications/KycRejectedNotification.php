<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class KycRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Recibe y almacena el motivo del rechazo
     */
    public function __construct(public string $reason)
    {
        //
    }

    /**
     * Actualiza la bdd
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
            'type' => 'kyc_rejected', 
            'title' => __('messages.notifications.kyc_rejected.title'),
            'message' => __('messages.notifications.kyc_rejected.message', [
                'reason' => $this->reason
            ]),
            'action_required' => false,
            'payload'         => [
                'reason' => $this->reason
            ],
            'actions'         => [
                // Lo enviamos a la vista para que vuelva a intentar el proceso
                'view_url' => route('kyc.verify'),
            ]
        ];
    }
}
