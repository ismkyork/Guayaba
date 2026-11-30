<?php

namespace App\Http\Controllers;

use App\Models\ProjectMatch;
use App\Models\Squad;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class ClientDashboardController extends Controller
{
    /**
     * Muestra el panel principal del cliente.
     */
    public function index(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();

        $projects = $user->projects()
            ->with(['squad', 'milestones'])
            ->latest('projects.created_at')
            ->get();

        $activeProjects = $projects
            ->where('status', '!=', 'completed')
            ->values()
            ->map(function ($project) {
                $totalMilestones = $project->milestones->count();
                $completedMilestones = $project->milestones->where('status', 'completed')->count();
                $progress = $totalMilestones > 0
                    ? (int) round(($completedMilestones / $totalMilestones) * 100)
                    : 0;

                $nextMilestone = $project->milestones
                    ->where('status', '!=', 'completed')
                    ->sortBy('due_date')
                    ->first();

                $score = (int) ($project->complexity_score ?? 0);
                $priority = match (true) {
                    $score >= 76 => 'CRITICA',
                    $score >= 51 => 'ALTA',
                    $score >= 26 => 'MEDIA',
                    default      => 'BAJA',
                };

                return [
                    'id'            => $project->id,
                    'name'          => mb_strtoupper($project->title, 'UTF-8'),
                    'squad'         => $project->squad ? mb_strtoupper($project->squad->squad_name, 'UTF-8') : 'SIN ASIGNAR',
                    'budget'        => $project->budget_range ? '$' . $project->budget_range : 'A CONVENIR',
                    'progress'      => $progress,
                    'nextMilestone' => $nextMilestone
                        ? mb_strtoupper($nextMilestone->title, 'UTF-8')
                        : 'SIN HITOS ASIGNADOS',
                    'priority'      => $priority,
                ];
            });

        $completedProjects = $projects
            ->where('status', 'completed')
            ->values()
            ->map(fn ($project) => [
                'id'            => $project->id,
                'name'          => mb_strtoupper($project->title, 'UTF-8'),
                'squad'         => $project->squad ? mb_strtoupper($project->squad->squad_name, 'UTF-8') : 'SIN ASIGNAR',
                'budget'        => $project->budget_range ? '$' . $project->budget_range : 'A CONVENIR',
                'completedDate' => $project->updated_at ? $project->updated_at->format('Y-m-d') : 'N/A',
                'rating'        => (float) ($project->squad?->reputation_score ?? 5),
            ]);

        // Facturas generadas a partir de los hitos reales del cliente
        $allMilestones = $projects->flatMap(function ($project) {
            return $project->milestones->map(fn ($milestone) => [
                'milestone'     => $milestone,
                'project_title' => mb_strtoupper($project->title, 'UTF-8'),
            ]);
        });

        $investedTotal = $allMilestones
            ->filter(fn ($item) => in_array($item['milestone']->status, ['funded', 'in_review', 'completed']))
            ->sum(fn ($item) => (float) $item['milestone']->amount);

        $invoices = $allMilestones
            ->sortByDesc(fn ($item) => $item['milestone']->due_date ?? $item['milestone']->created_at)
            ->take(6)
            ->values()
            ->map(function ($item) {
                $m = $item['milestone'];
                $isPaid = in_array($m->status, ['funded', 'in_review', 'completed']);

                return [
                    'id'      => 'INV-' . str_pad((string) $m->id, 3, '0', STR_PAD_LEFT),
                    'project' => $item['project_title'],
                    'amount'  => '$' . number_format((float) $m->amount, 2),
                    'date'    => $m->due_date
                        ? Carbon::parse($m->due_date)->format('Y-m-d')
                        : ($m->created_at ? $m->created_at->format('Y-m-d') : 'N/A'),
                    'status'  => $isPaid ? 'PAGADO' : 'PENDIENTE',
                ];
            });

        $formattedBudget = $investedTotal >= 1000
            ? '$' . number_format($investedTotal / 1000, 1) . 'K'
            : '$' . number_format($investedTotal, 0);

        return Inertia::render('Client/Dashboard', [
            'summary' => [
                'activeCount'    => $activeProjects->count(),
                'completedCount' => $completedProjects->count(),
                'investedBudget' => $formattedBudget,
            ],
            'activeProjects'    => $activeProjects,
            'completedProjects' => $completedProjects,
            'invoices'          => $invoices,
        ]);
    }

    /**
     * Muestra los proyectos del cliente con su progreso real basado en hitos.
     */
    public function projects(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();

        $allProjects = $user->projects()
            ->with(['skills', 'squad', 'milestones'])
            ->latest('projects.created_at')
            ->get();

        $statusLabels = [
            'draft'       => 'BORRADOR',
            'open'        => 'ABIERTO',
            'matched'     => 'SQUAD ASIGNADO',
            'in_progress' => 'EN DESARROLLO',
            'completed'   => 'COMPLETADO',
        ];

        $formatProject = function ($project) use ($statusLabels) {
            $totalMilestones = $project->milestones->count();
            $completedMilestones = $project->milestones->where('status', 'completed')->count();

            $progressPercentage = $project->status === 'completed'
                ? 100
                : ($totalMilestones > 0 ? (int) round(($completedMilestones / $totalMilestones) * 100) : 0);

            $nextMilestone = $project->status === 'completed'
                ? null
                : $project->milestones
                    ->where('status', '!=', 'completed')
                    ->sortBy('due_date')
                    ->first();

            $squad = $project->squad;

            $dueDate = ($nextMilestone && $nextMilestone->due_date)
                ? Carbon::parse($nextMilestone->due_date)->format('d/m/Y')
                : 'POR DEFINIR';

            $milestoneText = $nextMilestone
                ? mb_strtoupper($nextMilestone->title, 'UTF-8')
                : ($totalMilestones > 0 ? 'TODOS LOS HITOS COMPLETADOS' : 'SIN HITOS ASIGNADOS');

            return [
                'id'            => $project->id,
                'name'          => mb_strtoupper($project->title, 'UTF-8'),
                'squad'         => $squad ? $squad->squad_name : 'SIN ASIGNAR',
                'budget'        => $project->budget_range ? '$' . $project->budget_range : 'A CONVENIR',
                'progress'      => $progressPercentage,
                'nextMilestone' => $milestoneText,
                'dueDate'       => $dueDate,
                'status'        => $statusLabels[$project->status] ?? mb_strtoupper($project->status, 'UTF-8'),
                'priority'      => ($project->complexity_score && $project->complexity_score > 7) ? 'ALTA' : 'NORMAL',
                'skills'        => $project->skills ?? [],
            ];
        };

        $activeProjects = $allProjects->where('status', '!=', 'completed')->map($formatProject)->values();
        $completedProjects = $allProjects->where('status', 'completed')->map($formatProject)->values();

        return Inertia::render('Client/Projects', [
            'activeProjects'    => $activeProjects,
            'completedProjects' => $completedProjects,
        ]);
    }
    /**
     * Muestra la vista de creación de proyecto del cliente.
     */
    public function createProject(): Response
    {
        return Inertia::render('Client/CreateProject');
    }

    /**
     * Muestra la vista de soporte para clientes.
     */
    public function support(): Response
    {
        return Inertia::render('Client/Support');
    }

    /**
     * Muestra la vista de chat para clientes.
     */
    public function chat(): Response
    {
        return Inertia::render('Client/Chat');
    }

    /**
     * Muestra el catálogo de escuadrones posicionando primero a los Squads con Plan Pro.
     */
    public function marketplace(Request $request): Response
    {
       $completedMatchesConstraint = function ($query): void {
            $query->where('status', ProjectMatch::STATUS_CONTRACT_SIGNED)
                ->whereHas('project', fn ($projectQuery) => $projectQuery->where('status', 'completed'));
        };

        $parseRange = static function (string $value): array {
            $value = trim($value);

            if (str_ends_with($value, '+')) {
                return [(int) rtrim($value, '+'), null];
            }

            $parts = explode('-', $value);

            return count($parts) === 2
                ? [(int) $parts[0], (int) $parts[1]]
                : [(int) $parts[0], (int) $parts[0]];
        };

        $query = Squad::query()
            ->with(['leader'])
            ->withCount([
                'members',
                'matches as completed_projects_count' => $completedMatchesConstraint,
            ]);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('squad_name', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filtro por reputación (1 a 5, redondeando .5 hacia arriba)
        if ($request->filled('reputation')) {
            $query->whereRaw('ROUND(reputation_score, 0) = ?', [(int) $request->input('reputation')]);
        }

        // Filtro por proyectos completados usando whereHas (compatible con paginate en MySQL)
        if ($request->filled('completed_projects')) {
            [$min, $max] = $parseRange($request->string('completed_projects')->toString());

            $query->whereHas('matches', $completedMatchesConstraint, '>=', $min);

            if ($max !== null) {
                $query->whereHas('matches', $completedMatchesConstraint, '<=', $max);
            }
        }

        // Filtro por cantidad de miembros usando has (compatible con paginate en MySQL)
        if ($request->filled('members')) {
            [$min, $max] = $parseRange($request->string('members')->toString());

            $query->has('members', '>=', $min);

            if ($max !== null) {
                $query->has('members', '<=', $max);
            }
        }

        if ($request->filled('plan_type')) {
            $query->where('plan_type', $request->string('plan_type')->toString());
        }

        $squadsPaginator = $query
            ->prioritizePro()
            ->paginate(6)
            ->withQueryString();

        $squadsPaginator->getCollection()->transform(function (Squad $squad): array {
            return [
                'id'                => $squad->id,
                'name'              => $squad->squad_name,
                'plan_type'         => $squad->plan_type ?? Squad::PLAN_ESENCIAL,
                'isPro'             => $squad->isPro(),
                'leader'            => $squad->leader
                    ? trim($squad->leader->name . ' ' . $squad->leader->last_name)
                    : 'Sin Líder',
                'specialty'         => $squad->specialty,
                'reputation'        => (int) round((float) $squad->reputation_score),
                'members'           => $squad->members_count,
                'projectsCompleted' => (int) $squad->completed_projects_count,
                'description'       => $squad->description
                    ?? ('Equipo especializado en ' . $squad->specialty . ' listos para tu proyecto.'),
                'image'             => $squad->logo_path
                    ? asset('storage/squads/' . $squad->logo_path)
                    : null,
            ];
        });

        /** @var User $user */
        $user = $request->user();

        $clientProjects = $user->projects()
            ->where('projects.status', 'open')
            ->select('projects.id', 'projects.title', 'projects.budget_range', 'projects.status')
            ->latest('projects.created_at')
            ->get();

        return Inertia::render('Client/MarketPlace', [
            'squads'           => $squadsPaginator,
            'clientProjects'   => $clientProjects,
            'filters'          => $request->only([
                'search',
                'reputation',
                'completed_projects',
                'members',
                'plan_type',
            ]),
            'planCapabilities' => $user->clientProfile
                ? $user->clientProfile->getPlanCapabilities()
                : [],
        ]);
    }
}