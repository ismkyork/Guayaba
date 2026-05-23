<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Squad;

class SquadInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Squad $squad;
    public string $token;

    /**
     * Se crea la instancia del mensaje
     */
    public function __construct(Squad $squad, string $token)
    {
        $this->squad = $squad;
        $this->token = $token;
    }

    /**
     * Encabezado del mensaje
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '¡Unete a un squad en Guayaba!',
        );
    }

    /**
     * Obtiene el contenido del mensaje
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.squad_invitation',
        );
    }

    /**
     * Obtiene los archivos adjuntos del mensaje
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
