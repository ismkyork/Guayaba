<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ProjectMatch;
use App\Models\MatchMessage;
use App\Events\MatchMessageSent;
use App\Http\Requests\StoreMatchMessageRequest;
use Illuminate\Http\JsonResponse;

class MatchChatController extends Controller
{
    public function show(ProjectMatch $match): JsonResponse
    {
        // Authorization check to ensure only the client or developer can view messages
        $user = auth()->user();
        $match->loadMissing(['project', 'squad']);

        $isClient = $match->project && $match->project->user_id === $user->id;
        $isDeveloper = $match->squad && $match->squad->user_id === $user->id;

        if (!$isClient && !$isDeveloper) {
            abort(403, 'Unauthorized action.');
        }

        $messages = $match->messages()->with('sender')->orderBy('created_at', 'asc')->get();

        return response()->json($messages);
    }

    public function store(StoreMatchMessageRequest $request, ProjectMatch $match): JsonResponse
    {
        $user = auth()->user();
        $match->loadMissing(['project', 'squad']);

        $senderType = ($match->project && $match->project->user_id === $user->id) ? 'client' : 'developer';

        $message = $match->messages()->create([
            'sender_id' => $user->id,
            'sender_type' => $senderType,
            'text' => $request->validated('text'),
        ]);

        broadcast(new MatchMessageSent($message))->toOthers();

        return response()->json($message->load('sender'), 201);
    }
}
