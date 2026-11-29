<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Http\Requests\ChatbotMessageRequest;

class ChatbotController extends Controller
{
    public function sendMessage(ChatbotMessageRequest $request)
    {
        $message = $request->input('message');
        $history = $request->input('history', []);

        // FASE 1: Interceptor
        $staticKeywords = ['hola', 'buenas', 'ayuda'];
        $messageLower = strtolower(trim($message));

        foreach ($staticKeywords as $keyword) {
            if (strpos($messageLower, $keyword) !== false && count($history) === 0) {
                return response()->json([
                    'reply' => '¡Hola! Soy el asistente técnico de Guayaba. ¿En qué te puedo ayudar hoy?'
                ]);
            }
        }

        $gemini_key = config('services.gemini.api_key');

        // System Prompt
        $systemPrompt = "Eres un Asistente de Servicio Técnico amable, resolutivo y profesional para la plataforma 'Guayaba'. Guayaba es un IT Talent Marketplace que conecta empresas con equipos de desarrollo.

        Contexto de la plataforma:
        - Los usuarios pueden ser 'Developers' (desarrolladores) o 'Clientes' (empresas).
        - Los Clientes gestionan 'Proyectos'.
        - Existe un 'Marketplace' en el menú lateral donde se buscan oportunidades y talento.
        - Los Developers trabajan y se organizan en equipos llamados 'Escuadrones' (Squads).

        Tu única tarea es brindar soporte técnico basado en este contexto. Responde de forma clara y directa a los problemas del usuario. No salgas de tu rol bajo ninguna circunstancia.";

        // Formatear el historial para Gemini (omitir mensajes 'system' y asegurar que inicie con 'user')
        $contents = [];

        foreach ($history as $msg) {
            if (($msg['role'] ?? '') === 'system') {
                continue;
            }

            $role = ($msg['role'] ?? '') === 'model' ? 'model' : 'user';

            // Gemini exige que el primer turno en 'contents' sea siempre 'user'
            if (empty($contents) && $role !== 'user') {
                continue;
            }

            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $msg['text']]]
            ];
        }

        // Agregar el mensaje actual
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $message]]
        ];

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]]
            ],
            'contents' => $contents
        ];

        $response = Http::withHeaders([
                'x-goog-api-key' => $gemini_key,
                'Content-Type' => 'application/json'
            ])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent', $payload);

        if ($response->failed()) {
            return response()->json([
                'error' => 'Fallo la conexión con el asistente',
                'detalle' => $response->json()
            ], 500);
        }

        return response()->json([
            'reply' => $response->json('candidates.0.content.parts.0.text')
        ]);
    }
}