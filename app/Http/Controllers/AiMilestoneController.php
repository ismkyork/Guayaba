<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiMilestoneController extends Controller
{
    public function generateMilestones(Request $request, Project $project)
    {
        // 1. AQUÍ SE CONECTAN: Rescatamos el Markdown que guardó el AiGeneratorController
        $requisitos = $project->detailed_requirements;
        $complejidad = $project->complexity_score;
        
        $gemini_key = config('services.gemini.api_key'); // O config('services.gemini.key') si lo cambiaste

        // 2. El Prompt específico para Hitos
        $prompt = "Actúa como un Project Manager Técnico y Ágil.
        Analiza los siguientes requerimientos de un proyecto y su complejidad ({$complejidad}/100).
        Tu trabajo es dividir el proyecto en hitos (milestones) lógicos de entrega y cobro.

        REGLAS DE CANTIDAD DE HITOS BASADAS EN LA COMPLEJIDAD:
        - De 1 a 25: Genera exactamente 2 hitos (Ej: 50% Anticipo/Diseño, 50% Entrega Final).
        - De 26 a 50: Genera 3 o 4 hitos.
        - De 51 a 100: Genera de 5 a 10 hitos.
        
        REGLA DE DINERO: La suma de todos los valores en la clave 'percentage' DEBE ser exactamente 100.

        REGLA ESTRICTA: Devuelve ÚNICAMENTE un array de objetos JSON válido con esta estructura exacta. NO uses markdown fuera del JSON:
        [
            {
                \"title\": \"Nombre corto (ej: Diseño UI/UX)\",
                \"percentage\": 30,
                \"description\": \"Breve descripción técnica de la fase.\"
            }
        ]

        Requerimientos del Proyecto:
        " . $requisitos;

        // 3. Petición a Google Gemini (Usando tu misma estructura)
        $response = Http::withoutVerifying()
            ->withHeaders([
                'x-goog-api-key' => $gemini_key,
                'Content-Type' => 'application/json'
            ])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent', [
                'contents' => [
                    ['parts' => [['text' => $prompt]]]
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json'
                ]
            ]);

        if ($response->failed()) {
            return response()->json([
                'error' => 'Falló la conexión con Gemini para generar hitos',
                'detalle' => $response->json()
            ], 500);
        }

        // 4. Procesar la respuesta
        $iaText = $response->json('candidates.0.content.parts.0.text');
        $aiMilestones = json_decode($iaText, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'error' => 'La IA no generó JSON válido',
                'detalle' => $iaText
            ], 500);
        }

        // 5. Validación Matemática Rápida
        $suma = collect($aiMilestones)->sum('percentage');
        if ($suma !== 100) {
            return response()->json([
                'error' => "La IA sumó {$suma}% en lugar de 100%. Por favor, intenta generar de nuevo."
            ], 422);
        }

        // 6. Retornamos el array limpio al Frontend
        return response()->json([
            'success' => true,
            'milestones' => $aiMilestones
        ]);
    }
}