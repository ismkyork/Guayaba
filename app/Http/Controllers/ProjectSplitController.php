<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMatch;
use App\Models\ProjectSplit;
use App\Models\User;
use App\Notifications\SplitProposedNotification;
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
            'splits.*.user_id' => 'required|distinct|exists:users,id',
            'splits.*.percentage' => 'required|numeric|min:0|max:100',
        ]);

        $squad = $request->user()->ledSquad;

        $match = $squad
            ? $project->matches()->where('squad_id', $squad->id)->latest('id')->first()
            : null;

        if (!$match) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'No tienes permiso para hacer esto.'], 403);
            }
            abort(403, 'No tienes permiso para hacer esto.');
        }
        if ($match->status === ProjectMatch::STATUS_CONTRACT_SIGNED) {
            $msg = 'No puedes modificar el reparto porque el contrato ya fue firmado.';
            if ($request->expectsJson()) {
                return response()->json(['error' => $msg], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        // Filtramos miembros con porcentaje mayor a 0
        $activeSplits = collect($request->splits)->filter(fn ($s) => $s['percentage'] > 0);
        $suma = $activeSplits->sum('percentage');

        if (abs($suma - 100) > 0.01) {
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

        // Notificamos a los demás miembros del squad con enlace directo a la sala de negociación
        $memberIds = $activeSplits
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => $id === (int) $request->user()->id)
            ->values();

        $membersById = User::whereIn('id', $memberIds)->get()->keyBy('id');

        foreach ($activeSplits as $split) {
            $memberId = (int) $split['user_id'];
            if ($memberId === (int) $request->user()->id) {
                continue;
            }

            if ($member = $membersById->get($memberId)) {
                $member->notify(new SplitProposedNotification(
                    $squad,
                    $project,
                    $match,
                    (float) $split['percentage']
                ));
            }
        }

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