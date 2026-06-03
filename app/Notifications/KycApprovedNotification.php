<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class KycApprovedNotification extends Notification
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
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title'      => '¡Identidad Verificada!',
            'message'    => 'Tu proceso de KYC ha sido aprobado. Ya tienes acceso total para unirte a un Squad.',
            'icon'       => 'check-circle', // Para que el frontend sepa que ícono pintar
            'type'       => 'success',      // Para darle color
            'action_url' => '/squads',
        ];
    }
}
