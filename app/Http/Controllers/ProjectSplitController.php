<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectSplit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectSplitController extends Controller
{
    /**
     * El Líder propone cómo se reparte el dinero
     */
    public function proposeSplits(Request $request, Project $project)
    {
        // 1. Validamos que envíen un array de splits: [{user_id: 1, percentage: 50}, {user_id: 2, percentage: 50}]
        $request->validate([
            'splits' => 'required|array',
            'splits.*.user_id' => 'required|exists:users,id',
            'splits.*.percentage' => 'required|numeric|min:1|max:100',
        ]);

        $squad = $request->user()->ledSquad;

        if (!$squad || $project->squad_id !== $squad->id) {
            return response()->json(['error' => 'No tienes permiso para hacer esto.'], 403);
        }

        // 2. Validación Matemática: ¿Suma exactamente 100?
        $suma = collect($request->splits)->sum('percentage');
        
        // Usamos round() por si mandan 33.33 + 33.33 + 33.34
        if (round($suma) != 100) {
            return response()->json(['error' => "Los porcentajes suman {$suma}%. Deben sumar exactamente 100%."], 422);
        }

        DB::transaction(function () use ($request, $project, $squad) {
            // Borramos propuestas viejas si el líder está recalculando
            ProjectSplit::where('project_id', $project->id)->delete();

            // Insertamos las nuevas
            foreach ($request->splits as $split) {
                ProjectSplit::create([
                    'project_id' => $project->id,
                    'squad_id' => $squad->id,
                    'user_id' => $split['user_id'],
                    'percentage' => $split['percentage'],
                    'status' => 'pending'
                ]);

                // OPCIONAL: Aquí puedes disparar una notificación a cada usuario
                // User::find($split['user_id'])->notify(new SplitProposedNotification($project, $split['percentage']));
            }
        });

        return response()->json(['success' => true, 'message' => 'Porcentajes asignados. Esperando confirmación del equipo.']);
    }

    /**
     * El Miembro del equipo acepta su porcentaje
     */
    public function acceptSplit(Request $request, Project $project)
    {
        $split = ProjectSplit::where('project_id', $project->id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $split->update(['status' => 'accepted']);

        return response()->json(['success' => true, 'message' => 'Has aceptado tu porcentaje.']);
    }
}