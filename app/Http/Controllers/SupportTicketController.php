<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Events\TicketMessageCreated;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class SupportTicketController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'history' => 'required|array',
        ]);

        $ticket = SupportTicket::create([
            'user_id' => Auth::id(),
            'status' => 'open',
        ]);

        foreach ($request->history as $msg) {
            TicketMessage::create([
                'support_ticket_id' => $ticket->id,
                'role' => $msg['role'] === 'model' ? 'support' : 'user',
                'text' => $msg['text'],
            ]);
        }

        return response()->json([
            'ticket_id' => $ticket->id,
        ]);
    }

    public function storeMessage(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'text' => 'required|string',
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Asegurarse de que el usuario tiene acceso
        if ($ticket->user_id !== $user->id && !$user->hasRole('admin')) {
            abort(403);
        }

        $role = $user->hasRole('admin') ? 'support' : 'user';

        $message = TicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'role' => $role,
            'text' => $request->text,
        ]);

        broadcast(new TicketMessageCreated($message))->toOthers();

        return response()->json($message);
    }

    public function closeTicket(SupportTicket $ticket)
    {
        /** @var User $user */
        $user = Auth::user();

        // Solo los admins pueden cerrar tickets
        if (!$user->hasRole('admin')) {
            abort(403);
        }

        // Cambiar estado a cerrado
        $ticket->update(['status' => 'closed']);

        // Crear un mensaje automático del sistema
        $message = TicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'role' => 'system',
            'text' => __('messages.support.ticket_closed'),
        ]);

        // Avisarle al cliente por WebSockets usando el mismo evento que ya tenemos
        broadcast(new TicketMessageCreated($message))->toOthers();

        return response()->json(['success' => true, 'message' => $message]);
    }

    public function index()
    {
        $tickets = SupportTicket::with('user')->orderBy('created_at', 'desc')->get();
        return response()->json($tickets);
    }

    public function show(SupportTicket $ticket)
    {
        /** @var User $user */
        $user = Auth::user();

        // Asegurarse de que el usuario tiene acceso
        if ($ticket->user_id !== $user->id && !$user->hasRole('admin')) {
            abort(403);
        }

        return response()->json($ticket->messages);
    }
}
