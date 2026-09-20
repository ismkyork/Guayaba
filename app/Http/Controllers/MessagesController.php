<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    public function index(Project $project)
    {
        // Validar que el usuario sea parte del proyecto
        $user = Auth::user();
        $isClient = $project->client_id === $user->id;
        $isSquadLeader = $project->squad && $project->squad->leader_user_id === $user->id;

        if (!$isClient && !$isSquadLeader) {
            return abort(403, "Solo el líder del escuadrón puede comunicarse con el cliente.");
        }

        // NDA Firmado y Proyecto en curso/acordado
        if ($project->status !== 'in_progress' && !$project->nda_signed) {
            return back()->with('error', 'Debes firmar el contrato de confidencialidad para acceder al chat.');
        }

        return Inertia::render('Messages/Index', [
            'project' => $project
        ]);
    }
}