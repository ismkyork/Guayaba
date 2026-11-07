<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\JsonResponse;

class AiGeneratorController extends Controller
{
    public function generateProjectDetails(Request $request): JsonResponse
    {
        $user = $request->user();
        $clientProfile = $user?->clientProfile;

        

        // 1. Verificación de suscripción: Exclusivo para clientes con Plan Pro 
        if (!$clientProfile || !$clientProfile->isPro()) {
            return response()->json([
                'success' => false,
                'error' => __('messages.ai.errors.pro_plan_required'),
            ], 403);
        }

        // 2. Validación estricta: exigimos que envíen la idea y que tenga al menos 10 caracteres
        $validated =$request->validate([
            'client_idea' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $idea = $validated['client_idea'];
        $geminiKey = config('services.gemini.key', env('GEMINI_API_KEY')); // Configuración segura


        // 3. Petición a Google Gemini usando un método privado para el prompt
        $response = Http::withoutVerifying()
            ->withHeaders([
                'x-goog-api-key' => $geminiKey,
                'Content-Type' => 'application/json'
            ])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent', [
                'contents' => [
                    ['parts' => [['text' => $this->buildArchitectPrompt($idea)]]]
                ],
                // Configuración nativa de Gemini para forzar JSON puro
                'generationConfig' => [
                    'responseMimeType' => 'application/json'
                ]
            ]);

        if ($response->failed()) {
            return response()->json([
                'error' => __('messages.ai.errors.connection_failed'),
                'detalle' => $response->json()
            ], 500);
        }

        // 4. Extraemos el texto crudo que devolvió Gemini
        $iaText = $response->json('candidates.0.content.parts.0.text');

        // 5. Convertimos ese texto (String) a un Array asociativo de PHP
        $aiData = json_decode($iaText ?? '', true);

        // 6. Verificamos que el JSON se haya decodificado correctamente
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($aiData)) {
            return response()->json([
                'error' => __('messages.ai.errors.invalid_json'),
                'detalle' => $iaText // Lo enviamos para ver qué locura respondió la IA
            ], 500);
        }

        // 7. Se lo enviamos separadito y limpio lau vista 
        return response()->json([
            'success' => true,
            'title' => $aiData['title'] ?? 'Proyecto sin título',
            'complexity' => $aiData['complexity'] ?? 0,
            'budget_range' => $aiData['budget_range'] ?? 'No definido',
            'suggested_skills' => $aiData['suggested_skills'] ?? [], 
            'markdown' => $aiData['markdown'] ?? ''
        ]);
    }
    /**
     * Centraliza el prompt del Arquitecto para mantener el controlador limpio.
     */
    private function buildArchitectPrompt(string $idea): string
    {
        return <<<PROMPT
        Actúa como un Arquitecto de Software Senior y Evaluador de Proyectos. 
        Analiza la siguiente idea de proyecto.

        REGLA ESTRICTA: NO saludes, NO te despidas, NO incluyas introducciones. 
        Devuelve ÚNICAMENTE un objeto JSON válido con la siguiente estructura exacta (no agregues texto fuera del JSON, ni siquiera bloques de código markdown como ```json):

        {
            "title": "Un título corto, profesional y atractivo (máximo 6 palabras)",
            "complexity": [número entero calculado],
            "budget_range": "[Monto o rango sugerido en USD]",
            "suggested_skills": ["Tecnologia1", "Tecnologia2", "Tecnologia3"],
            "markdown": "[Aquí irá el reporte técnico en formato Markdown]"
        }

        REGLAS PARA EL CAMPO 'suggested_skills':
        - Devuelve un array de strings con un máximo de 6 tecnologías clave necesarias para este proyecto.
        - Usa nombres estándar de la industria (Ej: "Laravel", "Vue.js", "AWS", "MySQL", "React Native").

        REGLAS PARA EL CÁLCULO DEL CAMPO 'complexity' (Escala 1 al 100):
        - 10 a 25 (Baja): Landing pages, CRUDs básicos, apps informativas sin integraciones de terceros.
        - 26 a 50 (Media): E-commerce pequeños, pasarelas de pago estándar, roles de usuario, APIs simples.
        - 51 a 75 (Alta): Aplicaciones en tiempo real (WebSockets), múltiples integraciones de APIs complejas, arquitecturas SaaS.
        - 76 a 100 (Crítica): Motores de Inteligencia Artificial propios, procesamiento de video en tiempo real, infraestructuras bancarias o blockchain.

        REGLAS PARA EL CAMPO 'budget_range':
        - Analiza la idea y la complejidad técnica para estimar un precio justo de mercado en dólares (USD).
        - Devuelve únicamente el número como string (ej: "3500") o un rango ajustado (ej: "3000-4000"). No uses símbolos de dólar.

        REGLAS PARA EL CAMPO 'markdown':
        Debes redactar la propuesta técnica detallada utilizando EXACTAMENTE este formato (recuerda usar \n para los saltos de línea dentro del valor del JSON):

        ## Resumen del Proyecto
        (Un párrafo profesional y persuasivo que describa la visión y el valor del producto)

        ## Características Core
        (Lista 4-5 funcionalidades principales en viñetas)

        ## Estimación de Presupuesto
        (Una breve justificación explicando el 'budget_range' sugerido)

        ## Stack Tecnológico Estratégico
        * **Frontend:** (Sugerencia y por qué brevemente)
        * **Backend:** (Sugerencia y por qué brevemente)
        * **Base de Datos:** (Sugerencia y por qué brevemente)

        Idea del cliente: {$idea}
        PROMPT;
    }
}