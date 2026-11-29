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

        // 1. Verificamos que el usuario autenticado tenga un perfil de cliente válido
        if (!$clientProfile) {
            return response()->json([
                'success' => false,
                'error'   => __('messages.project.errors.corrupt_client_profile'),
            ], 403);
        }

        // Determinamos si el cliente tiene acceso a la IA Avanzada (Plan Pro) o IA Básica (Plan Esencial)
        $isPro =$clientProfile->isPro();

        // 2. Validación estricta: exigimos que envíen la idea y que tenga al menos 10 caracteres
        $validated =$request->validate([
            'client_idea' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $idea = $validated['client_idea'];
        $geminiKey = config('services.gemini.key', config('services.gemini.api_key')); // Configuración segura


        // 3. Petición a Google Gemini construyendo el prompt según el nivel del plan (Básico o Pro)
        $response = Http::withoutVerifying()
            ->withHeaders([
                'x-goog-api-key' => $geminiKey,
                'Content-Type'   => 'application/json',
            ])
            ->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent', [
                'contents' => [
                    ['parts' => [['text' => $this->buildArchitectPrompt($idea,$isPro)]]],
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                ],
            ]);

        if ($response->failed()) {
            return response()->json([
                'error'   => __('messages.ai.errors.connection_failed'),
                'detalle' => $response->json(),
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
            'ai_tier' => $isPro ? 'advanced' : 'basic',
            'title' => $aiData['title'] ?? 'Proyecto sin título',
            'general_objective' => $aiData['general_objective'] ?? $idea,
            'complexity' => $aiData['complexity'] ?? 0,
            'budget_range' => $aiData['budget_range'] ?? 'No definido',
            'suggested_skills' => $aiData['suggested_skills'] ?? [], 
            'markdown' => $aiData['markdown'] ?? '',
            'upgrade_notice'   => $isPro ? null : __('messages.ai.notices.basic_tier_limit'),
        ]);
    }
    /**
     * Construye el prompt del Arquitecto de Software ajustando la profundidad técnica según el plan (Esencial vs Pro).
     */
    private function buildArchitectPrompt(string $idea, bool$isPro): string
    {
        // Si es Plan Pro, genera el documento arquitectónico completo.
        // Si es Plan Esencial (Básico), redacta únicamente el resumen general protegiendo la confidencialidad.
        $markdownInstructions =$isPro
            ? <<<MD_PRO
        Debes redactar la propuesta técnica detallada (IA Avanzada - Plan Pro) utilizando EXACTAMENTE este formato (usa \\n para los saltos de línea dentro del JSON):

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
        MD_PRO
            : <<<MD_BASIC
        El cliente se encuentra en el Plan Básico (Publicación genérica confidencial). Debes redactar únicamente una descripción general profesional lista para ser publicada, utilizando EXACTAMENTE este formato (usa \\n para los saltos de línea dentro del JSON):

        ## Resumen General del Proyecto
        (Dos párrafos profesionales y claros que estructuren y mejoren la redacción de la idea del cliente de forma atractiva para los equipos de desarrollo, manteniendo protegidos los detalles críticos de arquitectura interna)
        MD_BASIC;

        return <<<PROMPT
        Actúa como un Arquitecto de Software Senior y Evaluador de Proyectos. 
        Analiza la siguiente idea de proyecto.

        REGLA ESTRICTA: NO saludes, NO te despidas, NO incluyas introducciones ni notas comerciales. 
        Devuelve ÚNICAMENTE un objeto JSON válido con la siguiente estructura exacta (no agregues texto fuera del JSON, ni siquiera bloques de código markdown como ```json):

        {
            "title": "Un título corto, profesional y atractivo (máximo 6 palabras)",
            "general_objective": "Un resumen ejecutivo profesional en 1 o 2 oraciones (máximo 250 caracteres) que mejore la idea del cliente",
            "complexity": [número entero calculado],
            "budget_range": "[Monto o rango sugerido en USD]",
            "suggested_skills": ["Tecnologia1", "Tecnologia2", "Tecnologia3"],
            "markdown": "[Aquí irá el reporte en formato Markdown]"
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
        {$markdownInstructions}

        Idea del cliente: {$idea}
        PROMPT;
    }
}