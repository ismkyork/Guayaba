<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function store(Request $request)
    {
        // Validamos que el frontend nos mande los datos requeridos
        $validatedData = $request->validate([
            'client_id' => 'required|exists:users,id', // Aseguramos que el ID del cliente exista en la tabla de usuarios
            'title' => 'required|string|max:255',
            'detailed_requirements' => 'required|string', // Aquí viene el Markdown de la IA
            'budget_range' => 'nullable|string|max:100',
            'status' => 'required|in:draft,open_for_bids,in_progress,completed'
        ]);

        // 2. Guardamos en la tabla 'projects' que me mostraste en la imagen
        $project = Project::create([
            'client_id' => $validatedData['client_id'], 
            'title' => $validatedData['title'],
            'detailed_requirements' => $validatedData['detailed_requirements'],
            'budget_range' => $validatedData['budget_range'] ?? 'No especificado',
            'status' => $validatedData['status'],
        ]);

        // 3. Le respondemos al frontend que todo salió bien
        return response()->json([
            'success' => true,
            'message' => '¡Proyecto guardado exitosamente en la base de datos!',
            'project' => $project
        ], 201);
    }
}
