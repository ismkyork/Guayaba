<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Events\TicketMessageCreated;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    // Crear un nuevo ticket desde el chatbot (Handoff)
    public function store(Request $request)
    {
        $request->validate([
            'history' => 'required|array'
        ]);

        $ticket = SupportTicket::create([
            'user_id' => Auth::id(),
            'status' => 'open'
        ]);

        foreach ($request->history as $msg) {
            TicketMessage::create([
                'support_ticket_id' => $ticket->id,
                'user_id' => $msg['role'] === 'user' ? Auth::id() : null,
                'role' => $msg['role'],
                'text' => $msg['text']
            ]);
        }

        return response()->json(['ticket_id' => $ticket->id], 201);
    }

    // Enviar un nuevo mensaje a un ticket existente
    public function sendMessage(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'text' => 'required|string'
        ]);

        // Asegurar que solo el dueño del ticket o un admin pueda enviar mensajes
        if (Auth::id() !== $ticket->user_id && Auth::user()->role->name !== 'admin') {
            abort(403);
        }

        $message = TicketMessage::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'role' => Auth::user()->role->name === 'admin' ? 'admin' : 'user',
            'text' => $request->text
        ]);

        broadcast(new TicketMessageCreated($message))->toOthers();

        return response()->json(['message' => $message]);
    }

    // Listar tickets activos para el Admin
    public function index()
    {
        // asumiendo que solo el admin accede aquí
        $tickets = SupportTicket::with('user')->orderBy('created_at', 'desc')->get();
        return response()->json($tickets);
    }

    // Obtener los mensajes de un ticket
    public function show(SupportTicket $ticket)
    {
        // asegurar que solo el dueño del ticket o un admin pueda ver los mensajes
        if (Auth::id() !== $ticket->user_id && Auth::user()->role->name !== 'admin') {
            abort(403);
        }

        return response()->json($ticket->messages);
    }
}
