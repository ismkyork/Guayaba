<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $user = auth()->user();

        // Validamos que la relación exista antes de intentar sacar el ID
        if (!$user->clientProfile) {
            return back()->withErrors(['error' => 'Tu perfil de cliente está incompleto o corrupto. Contacta a soporte.']);
        }
        
        if (!$user->clientProfile) {
                return back()->withErrors(['error' => 'Tu perfil de cliente está incompleto o corrupto. Contacta a soporte.']);
        }
        $validatedData = $request->validated();

        // Guardamos en la tabla, inyectando el client_id de forma segura desde el backend.
        $project = Project::create([
            'client_id' => $user->clientProfile->id,
            'title' => $validatedData['title'],
            'general_objective' => $validatedData['general_objective'],
            'detailed_requirements' => $validatedData['detailed_requirements'] ?? null,
            'complexity_score' => $validatedData['complexity_score'] ?? null,
            'budget_range' => $validatedData['budget_range'] ?? 'No especificado',
            'status' => $validatedData['status'] ?? 'open',
        ]);

        //  NUEVO: Conectamos las Skills generadas por la IA a la tabla pivote 'project_skill'
        if (!empty($validatedData['suggested_skills'])) {
            // Buscamos los IDs en la base de datos basándonos en los nombres que trajo la IA
            $skillIds = \App\Models\Skill::whereIn('name', $validatedData['suggested_skills'])->pluck('id');
            
            // Sincronizamos las relaciones en la tabla pivote
            $project->skills()->sync($skillIds);
        }

        // Redirigimos al frontend al estilo Inertia
        return redirect()->route('dashboard')
            ->with('success', '¡Proyecto y tecnologías guardadas exitosamente en la base de datos!');
    }
    public function index(Request $request): Response{
        $query = Project::query()
            ->with(['client.user:id,name,last_name', 'client'])
            // Solo proyectos disponibles
            ->where('status', 'open');

        // Filtro de búsqueda por título u objetivo
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('general_objective', 'like', "%{$search}%");
            });
        }

        // Filtro por complejidad (rango)
        if ($request->filled('complexity_score')) {
            $complexity = $request->complexity_score;
            if (str_contains($complexity, '-')) {
                [$min, $max] = explode('-', $complexity);
                $query->whereBetween('complexity_score', [(int)$min, (int)$max]);
            } else {
                $query->where('complexity_score', (int)$complexity);
            }
        }

        // Filtro por presupuesto (ahora usando LIKE para mayor flexibilidad)
        if ($request->filled('budget_range')) {
            $budget = $request->budget_range;
            // Eliminamos el signo $ y espacios para comparar mejor
            $budgetClean = str_replace(['$', ' '], '', $budget);
            // Si es "Menos de $5,000" → "%Menos de 5,000%"
            // Si es "$5,000 - $10,000" → "%5,000 - 10,000%"
            $query->where('budget_range', 'LIKE', "%{$budgetClean}%");
            // O mejor: comparar exacto después de limpiar
            // Pero para mantener compatibilidad, usamos LIKE
        }

        // Paginación
        $projects = $query->latest()->paginate(6)->withQueryString();

        // Formatear datos para el frontend
        // Formatear datos actuando como Adaptador Universal para el Frontend
        $formattedProjects = $projects->getCollection()->map(function ($project) {
            return [
                'id'                    => $project->id,
                'title'                 => $project->title,
                
                // MANDAMOS AMBOS NOMBRES PARA EL OBJETIVO:
                'general_objective'     => $project->general_objective,
                'objective'             => $project->general_objective ?? 'Sin objetivo definido',
                
                // MANDAMOS AMBOS NOMBRES PARA LA DESCRIPCIÓN:
                'detailed_requirements' => $project->detailed_requirements ?? 'Sin requisitos detallados',
                'description'           => $project->detailed_requirements ?? 'Sin requisitos detallados',

                'budget'                => $project->budget_range ?? 'A convenir',
                'budget_range'          => $project->budget_range ?? 'A convenir',
                'company'               => $project->client?->company_name ?? $project->client?->user?->name ?? 'Cliente independiente',
                'clientName'            => $project->client?->user?->name ?? 'Anónimo',
                'industry'              => $project->client?->industry ?? 'Tecnología',
                'status'                => $project->status,
                'created_at'            => $project->created_at,
                'complexity_score'      => $project->complexity_score,
            ];
        });

        $projects->setCollection($formattedProjects);

        return Inertia::render('Developer/MarketPlace', [
            'projects' => $projects, // Paginador con datos formateados
            'filters' => $request->only(['search', 'complexity_score', 'budget_range']),
        ]);
    }
}