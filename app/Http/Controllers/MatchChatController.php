<?php
namespace App\Http\Controllers;

use App\Events\MatchMessageSent;
use App\Http\Requests\StoreMatchMessageRequest;
use App\Models\ProjectMatch;
use App\Notifications\NewMessageNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MatchChatController extends Controller
{   
    /**
     * Obtiene el historial de mensajes de la sala de negociación validando que el usuario sea participante.
     */
    public function show(Request $request, ProjectMatch $match): JsonResponse
    {
        // Verificamos que el usuario autenticado pertenezca al proyecto
        abort_unless($match->isParticipant($request->user()), 403, __('messages.match.errors.unauthorized'));

        // Consultamos los mensajes ordenados cronológicamente junto con los datos del remitente
        $messages = $match->messages()
            ->with('sender')
            ->oldest()
            ->get();

        return response()->json($messages);
    }

    /**
     * Registra un nuevo mensaje en tiempo real validando el Plan Pro del cliente y notificando a la contraparte.
     */
    public function store(StoreMatchMessageRequest $request, ProjectMatch $match): JsonResponse
    {
        $user = $request->user();

        // Validar que el usuario sea parte legítima de esta negociación
        abort_unless($match->isParticipant($user), 403, __('messages.match.errors.unauthorized'));

        // Regla Freemium: La comunicación directa en tiempo real requiere que el cliente del proyecto sea PRO
        $match->loadMissing('project.client');
        $clientProfile = $match->project?->client;

        // Dentro de MatchChatController::store()
        if (!$clientProfile || !$clientProfile->isPro()) {
            return response()->json([
                'upgrade_required' => true,
                'feature_name'     => 'el chat directo en tiempo real',
                'message'          => __('messages.membership.errors.chat_requires_pro'),
            ], 403);
        }

        
        $message = $match->messages()->create([
            'sender_id' => $user->id,
            'sender_type' => $match->isClient($user) ? 'client' : 'developer',
            'text' => $request->validated('text'),
        ]);

        //  Emitimos el evento por WebSockets (Reverb/Pusher) a los demás conectados en la sala
        broadcast(new MatchMessageSent($message))->toOthers();

        // Notificación a la contraparte
        if ($recipient = $match->getCounterpart($user)) {
            $recipient->notify(new NewMessageNotification(
                sender: $user,
                content: $message->text,
                chatUrl: route('chat.view', $match->id),
                contextName: $match->project?->title
            ));
        }

        return response()->json($message->load('sender'), 201);
    }


}
