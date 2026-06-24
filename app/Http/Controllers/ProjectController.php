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
    
    // Obtenemos solo los datos validados del Form Request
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

    // ✨ NUEVO: Conectamos las Skills generadas por la IA a la tabla pivote 'project_skill'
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
        $projects = Project::query()
            ->with(['client.user:id,name,last_name'])
            // Solo proyectos disponibles
            ->where('status', 'open')

            //Filtro de Búsqueda de texto (Título y Objetivos)
            ->when($request->search, function ($query, $search) {
                
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('general_objective', 'like', "%{$search}%");
                });
           })
           // Filtro por Complejidad exacta
            ->when($request->complexity_score, function ($query, $complexity) {
                $query->where('complexity_score', $complexity);
            })
            
            // Filtro por Presupuesto
            ->when($request->budget_range, function ($query, $budget) {
                $query->where('budget_range', $budget);
            })
            // Más recientes primero
            ->latest() 
            
            // Paginación y preservación de URL
            ->paginate(12)
            ->withQueryString(); // Mantiene los filtros activos al cambiar de página

        
        // Renderizado de la vista con Inertia
        return Inertia::render('Developer/MarketPlace', [
            'projects' => $projects,
            // Devolvemos los filtros al frontend para que los inputs no se borren 
            // al recargar los resultados.
            'filters' => $request->only(['search', 'complexity_score', 'budget_range'])
        ]);
    }

}