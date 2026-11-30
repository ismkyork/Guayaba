<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMatch;
use App\Models\Squad;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Carbon;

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
            $members = $currentSquad->members()->select('users.id', 'users.name', 'users.last_name')->get();

            $formatMember = function ($member, string $roleLabel): array {
                $fullName = trim(($member->name ?? '') . ' ' . ($member->last_name ?? ''));
                return [
                    'id'     => $member->id,
                    'name'   => $fullName ?: 'Sin nombre',
                    'role'   => $roleLabel,
                    'avatar' => mb_strtoupper(mb_substr($member->name ?? 'U', 0, 1, 'UTF-8'), 'UTF-8'),
                ];
            };

            if ($leader) $squadMembers[] = $formatMember($leader, 'LÍDER TÉCNICO');
            foreach ($members as $member) {
                if ($member->id === ($leader->id ?? null)) continue;
                $squadMembers[] = $formatMember($member, 'MIEMBRO');
            }
        }

        $activeProject = null;
        $tasks = [];
        $activeProjectsCount = 0;
        $pendingTasksCount = 0;
        $earningsAmount = 0.0;
        $inProgressAmount = 0.0;
        
        // Variables para los valores anteriores
        $prevEarnings = 0.0;
        $prevInProgress = 0.0;
        $prevActiveProjects = 0;
        $prevPendingTasks = 0;

        if ($currentSquad) {
            $squadProjects = Project::query()
                ->whereHas('matches', function ($query) use ($currentSquad) {
                    $query->where('squad_id', $currentSquad->id)
                        ->where('status', ProjectMatch::STATUS_CONTRACT_SIGNED);
                })
                ->with(['client.user:id,name,last_name', 'milestones'])
                ->latest('id')
                ->get();

            $activeProjects = $squadProjects->whereIn('status', ['matched', 'in_progress'])->values();
            $activeProjectsCount = $activeProjects->count();
            
            // Cálculo instantáneo para proyectos: Si se creó un proyecto hoy, el anterior es count-1
            $prevActiveProjects = max(0, $activeProjectsCount - $squadProjects->where('created_at', '>=', now()->startOfDay())->count());

            $allMilestones = $squadProjects->flatMap(fn (Project $p) => $p->milestones);
            $pendingTasksCount = $allMilestones->where('status', '!=', 'completed')->count();
            
            // Cálculo instantáneo para tareas
            $prevPendingTasks = max(0, $pendingTasksCount - $allMilestones->where('status', '!=', 'completed')->where('created_at', '>=', now()->startOfDay())->count());

            $squadWallet = $currentSquad->wallet()->first();
            $completedMilestonesAmount = (float) $allMilestones->where('status', 'completed')->sum('amount');
            $heldMilestonesAmount = (float) $allMilestones->whereIn('status', ['funded', 'in_review'])->sum('amount');

            $earningsAmount = ($squadWallet && (float) $squadWallet->balance_available > 0)
                ? (float) $squadWallet->balance_available
                : $completedMilestonesAmount;

            $inProgressAmount = ($squadWallet && (float) $squadWallet->balance_held > 0)
                ? (float) $squadWallet->balance_held
                : $heldMilestonesAmount;
                
            // Cálculo instantáneo para ganancias y en proceso
            // Restamos el monto del último hito movido hoy para saber el "valor anterior"
            $lastEarningMilestone = $allMilestones->where('status', 'completed')->sortByDesc('updated_at')->first();
            $prevEarnings = $earningsAmount - ($lastEarningMilestone && $lastEarningMilestone->updated_at >= now()->startOfDay() ? (float) $lastEarningMilestone->amount : 0);
            
            $lastInProgressMilestone = $allMilestones->whereIn('status', ['funded', 'in_review'])->sortByDesc('updated_at')->first();
            $prevInProgress = $inProgressAmount - ($lastInProgressMilestone && $lastInProgressMilestone->updated_at >= now()->startOfDay() ? (float) $lastInProgressMilestone->amount : 0);

            $project = $activeProjects->first();

            if ($project) {
                $clientName = $project->client ? ($project->client->company_name ?: $project->client->user?->name) : 'Cliente no asignado';
                $totalMilestones = $project->milestones->count();
                $completedMilestones = $project->milestones->where('status', 'completed')->count();
                $progress = $totalMilestones > 0 ? (int) round(($completedMilestones / $totalMilestones) * 100) : 0;

                $activeProject = [
                    'id'          => $project->id,
                    'name'        => mb_strtoupper($project->title ?? 'PROYECTO SIN TÍTULO', 'UTF-8'),
                    'client'      => mb_strtoupper($clientName ?? 'DESCONOCIDO', 'UTF-8'),
                    'budget'      => $project->budget_range ? '$' . $project->budget_range : 'A CONVENIR',
                    'description' => $project->general_objective ? mb_strtoupper($project->general_objective, 'UTF-8') : 'SIN DESCRIPCIÓN REGISTRADA.',
                    'progress'    => $progress,
                ];

                $tasks = $project->milestones
                    ->sortBy(fn ($m) => $m->due_date ? Carbon::parse($m->due_date)->timestamp : PHP_INT_MAX)
                    ->values()
                    ->map(fn ($m): array => [
                        'id'        => $m->id,
                        'name'      => mb_strtoupper($m->title ?? 'HITO SIN TÍTULO', 'UTF-8'),
                        'completed' => $m->status === 'completed',
                        'dueDate'   => $m->due_date ? Carbon::parse($m->due_date)->format('Y-m-d') : 'POR DEFINIR',
                    ])
                    ->all();
            }
        }

        // Calculadora de porcentajes instantáneos
        $calcInstantChange = function ($current, $previous) {
            // Si el valor anterior era 0, mostramos el número absoluto (ej. +1)
            if ($previous == 0) {
                return $current > 0 ? "+{$current}" : '0%';
            }
            
            $percent = round((($current - $previous) / $previous) * 100);
            
            // Si no hubo cambios, mostramos 0%
            if ($percent == 0) return '0%';
            
            return ($percent > 0 ? '+' : '') . $percent . '%';
        };

        $earningsChange = $calcInstantChange($earningsAmount, $prevEarnings);
        $inProgressChange = $calcInstantChange($inProgressAmount, $prevInProgress);
        $activeProjectsChange = $calcInstantChange($activeProjectsCount, $prevActiveProjects);
        $pendingTasksChange = $calcInstantChange($pendingTasksCount, $prevPendingTasks);

        $formatMoney = static fn (float $amount): string => $amount >= 1000
            ? '$' . number_format($amount / 1000, 1) . 'K'
            : '$' . number_format($amount, 0);

        return Inertia::render('Developer/Dashboard', [
            'managedSquadId'   => $managedSquad?->id,
            'squadMembers'     => $squadMembers,
            'isSquadLeader'    => $isLeader,
            'activeProject'    => $activeProject,
            'tasks'            => $tasks,
            'summary'          => [
                'earnings'         => $formatMoney($earningsAmount),
                'inProgress'       => $formatMoney($inProgressAmount),
                'activeProjects'   => $activeProjectsCount,
                'pendingTasks'     => $pendingTasksCount,
                'earningsChange'   => $earningsChange,
                'inProgressChange' => $inProgressChange,
                'projectsChange'   => $activeProjectsChange,
                'tasksChange'      => $pendingTasksChange,
            ],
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
