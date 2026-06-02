<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiGeneratorController extends Controller
{
    public function generateProjectDetails(Request $request)
    {
        // 1. Validación estricta: exigimos que envíen la idea y que tenga al menos 10 caracteres
        $request->validate([
            'client_idea' => 'required|string|min:10|max:2000'
        ]);

        $idea = $request->input('client_idea');
        $gemini_key = env('GEMINI_API_KEY'); // Leemos la llave segura

        // 2. El Prompt Arquitecto
        $prompt = "Actúa como un Arquitecto de Software Senior. 
        Analiza la siguiente idea de proyecto y redacta una propuesta técnica detallada. 
        REGLA ESTRICTA: NO saludes, NO te despidas, NO incluyas introducciones ni conclusiones. 
        Devuelve ÚNICAMENTE el reporte utilizando el siguiente formato Markdown:

        ## Resumen del Proyecto
        (Un párrafo profesional y persuasivo que describa la visión y el valor del producto)

        ## Características Core
        (Lista 4-5 funcionalidades principales en viñetas)

        ## Stack Tecnológico Estratégico
        * **Frontend:** (Sugerencia y por qué brevemente)
        * **Backend:** (Sugerencia y por qué brevemente)
        * **Base de Datos:** (Sugerencia y por qué brevemente)
        * **Integraciones clave:** (Ej: Pasarelas de pago, mapas, etc.)

        Idea del cliente: " . $idea;

        // 3. Petición a Google
        $response = Http::withoutVerifying()
            ->withHeaders([
                'x-goog-api-key' => $gemini_key,
                'Content-Type' => 'application/json'
            ])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent', [
                'contents' => [
                    ['parts' => [['text' => $prompt]]]
                ]
            ]);

        if ($response->failed()) {
            return response()->json([
                'error' => 'Fallo la conexión con Google Gemini',
                'detalle' => $response->json()
            ], 500);
        }

        return response()->json([
            'success' => true,
            'ia_response' => $response->json('candidates.0.content.parts.0.text')
        ]);
    }
}