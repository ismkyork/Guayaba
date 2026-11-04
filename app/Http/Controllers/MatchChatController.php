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
    public function show(Request $request, ProjectMatch $match): JsonResponse
    {
        abort_unless($match->isParticipant($request->user()), 403, __('messages.match.errors.unauthorized'));

        $messages = $match->messages()
            ->with('sender')
            ->oldest()
            ->get();

        return response()->json($messages);
    }

    public function store(StoreMatchMessageRequest $request, ProjectMatch $match): JsonResponse
    {
        $user = $request->user();

        $message = $match->messages()->create([
            'sender_id' => $user->id,
            'sender_type' => $match->isClient($user) ? 'client' : 'developer',
            'text' => $request->validated('text'),
        ]);

        broadcast(new MatchMessageSent($message))->toOthers();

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
