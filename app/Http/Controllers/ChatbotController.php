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

        // Interceptor para palabras básicas y ahorrar costos de API
        $lowerMessage = strtolower(trim($message));
        $basicGreetings = ['hola', 'buenas', 'ayuda', 'buenos dias', 'buenas tardes', 'buenas noches', 'saludos', 'ola'];
        if (in_array($lowerMessage, $basicGreetings) && empty($history)) {
            return response()->json([
                'reply' => '¡Hola! Soy el Asistente de Servicio Técnico de Guayaba. ¿En qué puedo ayudarte hoy?'
            ]);
        }

        $gemini_key = env('GEMINI_API_KEY');

        // System Prompt
        $systemPrompt = "Eres un Asistente de Servicio Técnico amable, resolutivo y profesional para la plataforma 'Guayaba'. Tu única tarea es brindar soporte técnico. Responde de forma clara y directa a los problemas del usuario. No salgas de tu rol bajo ninguna circunstancia. Ten en cuenta este contexto sobre Guayaba: los usuarios pueden ser Developers o Clientes, gestionan 'Proyectos', existe un 'Marketplace' en su menú lateral y trabajan en equipos llamados 'Escuadrones' (Squads).";

        // Formatear el historial para Gemini
        $contents = [];

        // Si no tenemos la capacidad de enviar un system_instruction puro de forma sencilla,
        // lo inyectamos al principio de las instrucciones como parte del historial,
        // O usamos el campo 'system_instruction' de la API v1beta

        foreach ($history as $msg) {
            $contents[] = [
                'role' => $msg['role'] === 'model' ? 'model' : 'user',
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
