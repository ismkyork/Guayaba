<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMatch;
use App\Models\Squad;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DeveloperDashboardController extends Controller
{
    /**
     * Muestra el panel principal del desarrollador con su squad, miembros y proyecto activo.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $managedSquad = Squad::where('leader_user_id', $user->id)->first();
        $currentSquad = $managedSquad ?? $user->squads()->first();

        $squadMembers = [];
        $isLeader = false;

        if ($currentSquad) {
            $isLeader = $currentSquad->leader_user_id === $user->id;

            $leader = $currentSquad->leader()->select('id', 'name', 'last_name')->first();
            $members = $currentSquad->members()
                ->select('users.id', 'users.name', 'users.last_name')
                ->get();

            $formatMember = function ($member, string $roleLabel): array {
                $fullName = trim(($member->name ?? '') . ' ' . ($member->last_name ?? ''));

                return [
                    'id'     => $member->id,
                    'name'   => $fullName ?: 'Sin nombre',
                    'role'   => $roleLabel,
                    'avatar' => mb_strtoupper(mb_substr($member->name ?? 'U', 0, 1, 'UTF-8'), 'UTF-8'),
                ];
            };

            if ($leader) {
                $squadMembers[] = $formatMember($leader, 'LÍDER TÉCNICO');
            }

            foreach ($members as $member) {
                if ($member->id === ($leader->id ?? null)) {
                    continue;
                }
                $squadMembers[] = $formatMember($member, 'MIEMBRO');
            }
        }

        $activeProject = null;

        if ($currentSquad) {
            $project = Project::query()
                ->whereHas('matches', function ($query) use ($currentSquad) {
                    $query->where('squad_id', $currentSquad->id)
                        ->whereIn('status', [ProjectMatch::STATUS_CONTRACT_SIGNED, 'accepted']);
                })
                ->whereIn('status', ['matched', 'in_progress'])
                ->with(['client.user', 'milestones'])
                ->latest('id')
                ->first();

            if ($project) {
                $clientName = $project->client
                    ? ($project->client->company_name ?: $project->client->user?->name)
                    : 'Cliente no asignado';

                $totalMilestones = $project->milestones->count();
                $completedMilestones = $project->milestones->where('status', 'completed')->count();
                $progress = $totalMilestones > 0
                    ? (int) round(($completedMilestones / $totalMilestones) * 100)
                    : 0;

                $activeProject = [
                    'id'          => $project->id,
                    'name'        => mb_strtoupper($project->title ?? 'PROYECTO SIN TÍTULO', 'UTF-8'),
                    'client'      => mb_strtoupper($clientName ?? 'DESCONOCIDO', 'UTF-8'),
                    'budget'      => $project->budget_range ? '$' . $project->budget_range : 'A CONVENIR',
                    'description' => $project->general_objective
                        ? mb_strtoupper($project->general_objective, 'UTF-8')
                        : 'SIN DESCRIPCIÓN REGISTRADA.',
                    'progress'    => $progress,
                ];
            }
        }

        return Inertia::render('Developer/Dashboard', [
            'managedSquadId'   => $managedSquad?->id,
            'squadMembers'     => $squadMembers,
            'isSquadLeader'    => $isLeader,
            'activeProject'    => $activeProject,
            'planCapabilities' => $currentSquad ? $currentSquad->getPlanCapabilities() : [
                'plan_type'           => Squad::PLAN_ESENCIAL,
                'is_pro'              => false,
                'show_ads'            => true,
                'featured_visibility' => false,
            ],
        ]);
    }
    /**
     * Delega el listado de proyectos del desarrollador al ProjectController.
     */
    public function projects(Request $request)
    {
        return app(ProjectController::class)->devProjects($request);
    }

    /**
     * Delega el marketplace de proyectos con paginación al ProjectController.
     */
    public function marketplace(Request $request)
    {
        return app(ProjectController::class)->index($request);
    }
    /**
     * Muestra la vista de soporte para desarrolladores.
     */
    public function support(): Response
    {
        return Inertia::render('Developer/Support');
    }

    /**
     * Muestra la vista de chat para desarrolladores.
     */
    public function chat(): Response
    {
        return Inertia::render('Developer/Chat');
    }

}
