<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use Illuminate\Http\RedirectResponse;

class ProjectController extends Controller
{
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        // 1. Obtenemos solo los datos validados del Form Request
        $validatedData = $request->validated();

        // 2. Guardamos en la tabla, inyectando el client_id de forma segura desde el backend.
        // *Ajusta esto dependiendo de si usan la tabla users o una tabla clients separada*
        $project = Project::create([
            'client_id' => auth()->user()->clientProfile->id,
            'title' => $validatedData['title'],
            'general_objective' => $validatedData['general_objective'],
            'detailed_requirements' => $validatedData['detailed_requirements'] ?? null,
            'complexity_score' => $validatedData['complexity_score'] ?? null,
            'budget_range' => $validatedData['budget_range'] ?? 'No especificado',
            'status' => $validatedData['status'] ?? 'open',
        ]);

        // 3. Redirigimos al frontend al estilo Inertia
        // Asumiendo que tienes una ruta 'projects.index' o 'projects.show'
        return redirect()->route('dashboard')
            ->with('success', '¡Proyecto guardado exitosamente en la base de datos!');
    }
}