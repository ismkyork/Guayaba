<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SquadInvitationNotification extends Notification
{
    use Queueable;

    /**
     *  Recibe el nombre del equipo y de la persona que envía la invitación
     */
    public function __construct(public string $squadName, public string $inviterName)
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
        return ['Database'];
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
            'title'      => 'Invitación a Squad',
            'message'    => $this->inviterName . ' te ha invitado a unirte al squad "' . $this->squadName . '".',
            'icon'       => 'user-plus',
            'type'       => 'info', 
            'action_url' => '/squads',
        ];
    }
}
