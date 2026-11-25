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
        $request->validate([
            'splits' => 'required|array',
            'splits.*.user_id' => 'required|exists:users,id',
            'splits.*.percentage' => 'required|numeric|min:0|max:100',
        ]);

        $squad = $request->user()->ledSquad;

        $hasMatch = $squad && $project->matches()
            ->where('squad_id', $squad->id)
            ->exists();

        if (!$hasMatch) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'No tienes permiso para hacer esto.'], 403);
            }
            abort(403, 'No tienes permiso para hacer esto.');
        }

        // Filtramos miembros con porcentaje mayor a 0
        $activeSplits = collect($request->splits)->filter(fn ($s) => $s['percentage'] > 0);
        $suma = $activeSplits->sum('percentage');

        if (round($suma) != 100) {
            $msg = "Los porcentajes suman {$suma}%. Deben sumar exactamente 100%.";
            if ($request->expectsJson()) {
                return response()->json(['error' => $msg], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        DB::transaction(function () use ($activeSplits, $project, $squad, $request) {
            ProjectSplit::where('project_id', $project->id)->delete();

            foreach ($activeSplits as $split) {
                // Si el porcentaje es del propio líder, lo marcamos aceptado de una vez
                $isLeaderSelf = (int) $split['user_id'] === (int) $request->user()->id;

                ProjectSplit::create([
                    'project_id' => $project->id,
                    'squad_id' => $squad->id,
                    'user_id' => $split['user_id'],
                    'percentage' => $split['percentage'],
                    'status' => $isLeaderSelf ? 'accepted' : 'pending'
                ]);
            }
        });

        $successMsg = 'Porcentajes asignados. Esperando confirmación del equipo.';
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $successMsg]);
        }

        return redirect()->back()->with('success', $successMsg);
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

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Has aceptado tu porcentaje.']);
        }

        return redirect()->back()->with('success', 'Has aceptado tu porcentaje.');
    }
}