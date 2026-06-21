<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class KycApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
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
            'type' => 'kyc_approved', 
            'title' => __('messages.notifications.kyc_approved.title'),
            'message' => __('messages.notifications.kyc_approved.message'),
            'action_required' => false,
            'payload' => [],
            'actions' => [
                'view_url' => route('dashboard'), // Se devuelve al inicio
            ]
        ];
    }
}
