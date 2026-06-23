<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // <-- Cambiado a ShouldBroadcastNow
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\TicketMessage;

class TicketMessageCreated implements ShouldBroadcastNow // <-- Cambiado aquí también
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    
     //crear nuevo evento instannciado.
     
    public function __construct(TicketMessage $message)
    {
        $this->message = $message;
    }

    /**
     * para mantener el boradcast escuchando
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            // ¡EL GUION MÁGICO!
            new PrivateChannel('support-ticket.' . $this->message->support_ticket_id),
        ];
    }
}