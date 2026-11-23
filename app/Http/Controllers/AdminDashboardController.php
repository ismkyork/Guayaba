<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Squad;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;
use App\Http\Requests\Admin\StoreSquadRequest;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateSquadRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Milestone;
use Illuminate\Support\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Muestra el panel principal de administración.
     */
    public function index(): Response
    {
        $totalProjects = Project::count();
        $completedProjects = Project::where('status', 'completed')->count();
        $activeProjectsCount = Project::whereIn('status', ['open', 'matched', 'in_progress'])->count();
        $totalUsers = User::count();
        $totalSquads = Squad::count();
        $pendingMilestones = Milestone::where('status', '!=', 'completed')->count();

        $totalBudgetAmount = (float) Milestone::whereIn('status', ['funded', 'in_review', 'completed'])->sum('amount');
        $formattedBudget = $totalBudgetAmount >= 1000
            ? '$' . number_format($totalBudgetAmount / 1000, 1) . 'K'
            : '$' . number_format($totalBudgetAmount, 0);

        $statusLabels = [
            'draft'       => 'BORRADOR',
            'open'        => 'PENDIENTE',
            'matched'     => 'ASIGNADO',
            'in_progress' => 'EN PROGRESO',
            'completed'   => 'COMPLETADO',
        ];

        $recentProjects = Project::with([
            'client.user:id,name,last_name',
            'squad' => fn ($query) => $query->withCount('members'),
            'milestones:id,project_id,status,due_date',
        ])
            ->latest('id')
            ->take(5)
            ->get()
            ->map(function (Project $project) use ($statusLabels): array {
                $totalMilestones = $project->milestones->count();
                $completedMilestonesCount = $project->milestones->where('status', 'completed')->count();

                $progress = $project->status === 'completed'
                    ? 100
                    : ($totalMilestones > 0 ? (int) round(($completedMilestonesCount / $totalMilestones) * 100) : 0);

                $score = (int) ($project->complexity_score ?? 0);
                $priority = match (true) {
                    $score >= 76 => 'CRITICA',
                    $score >= 51 => 'ALTA',
                    $score >= 26 => 'MEDIA',
                    default      => 'BAJA',
                };

                $clientUser = $project->client?->user;
                $clientFullName = trim(($clientUser?->name ?? '') . ' ' . ($clientUser?->last_name ?? ''));

                return [
                    'id'       => $project->id,
                    'name'     => mb_strtoupper($project->title ?? 'SIN TÍTULO', 'UTF-8'),
                    'client'   => mb_strtoupper($project->client?->company_name ?: ($clientFullName ?: 'Cliente sin nombre'), 'UTF-8'),
                    'budget'   => $project->budget_range ? '$' . $project->budget_range : 'A CONVENIR',
                    'status'   => $statusLabels[$project->status] ?? 'DESCONOCIDO',
                    'progress' => $progress,
                    'team'     => mb_strtoupper($project->squad?->squad_name ?? 'Sin asignar', 'UTF-8'),
                    'deadline' => $project->milestones->max('due_date') ?? 'POR DEFINIR',
                    'members'  => $project->squad ? ($project->squad->members_count + 1) : 0,
                    'priority' => $priority,
                ];
            })
            ->values();

        $milestoneStatusLabels = [
            'pending'   => 'PENDIENTE',
            'funded'    => 'FINANCIADO',
            'in_review' => 'EN PROGRESO',
            'completed' => 'COMPLETADO',
        ];

        $recentMilestones = Milestone::with('project:id,title')
            ->latest('updated_at')
            ->take(5)
            ->get()
            ->map(fn (Milestone $milestone): array => [
                'id'        => $milestone->id,
                'project'   => mb_strtoupper($milestone->project?->title ?? 'SIN PROYECTO', 'UTF-8'),
                'milestone' => mb_strtoupper($milestone->title ?? 'HITO SIN TÍTULO', 'UTF-8'),
                'date'      => $milestone->due_date
                    ? Carbon::parse($milestone->due_date)->format('Y-m-d')
                    : 'POR DEFINIR',
                'status'    => $milestoneStatusLabels[$milestone->status] ?? mb_strtoupper((string) $milestone->status, 'UTF-8'),
            ])
            ->values();

        // Actividad reciente combinada a partir de registros reales de proyectos y usuarios
        $projectActivities = Project::with('client.user:id,name,last_name')
            ->latest('updated_at')
            ->take(4)
            ->get()
            ->map(function (Project $project): array {
                $clientUser = $project->client?->user;
                $actor = $project->client?->company_name
                    ?: trim(($clientUser?->name ?? '') . ' ' . ($clientUser?->last_name ?? ''));
                $timestamp = $project->updated_at ?? $project->created_at ?? now();

                return [
                    'id'         => 'project-' . $project->id,
                    'action'     => $project->status === 'completed' ? 'PROYECTO COMPLETADO' : 'NUEVO PROYECTO CREADO',
                    'project'    => mb_strtoupper($project->title ?? 'SIN TÍTULO', 'UTF-8'),
                    'user'       => mb_strtoupper($actor ?: 'SISTEMA', 'UTF-8'),
                    'time'       => mb_strtoupper(Carbon::parse($timestamp)->locale('es')->diffForHumans(), 'UTF-8'),
                    'sort_at'    => Carbon::parse($timestamp)->timestamp,
                ];
            });

        $userActivities = User::latest('created_at')
            ->take(4)
            ->get()
            ->map(function (User $user): array {
                $fullName = trim(($user->name ?? '') . ' ' . ($user->last_name ?? ''));
                $timestamp = $user->created_at ?? now();

                return [
                    'id'      => 'user-' . $user->id,
                    'action'  => 'USUARIO REGISTRADO',
                    'project' => '-',
                    'user'    => mb_strtoupper($fullName ?: $user->email, 'UTF-8'),
                    'time'    => mb_strtoupper(Carbon::parse($timestamp)->locale('es')->diffForHumans(), 'UTF-8'),
                    'sort_at' => Carbon::parse($timestamp)->timestamp,
                ];
            });

        $recentActivities = $projectActivities
            ->concat($userActivities)
            ->sortByDesc('sort_at')
            ->take(5)
            ->map(fn (array $item): array => [
                'id'      => $item['id'],
                'action'  => $item['action'],
                'project' => $item['project'],
                'user'    => $item['user'],
                'time'    => $item['time'],
            ])
            ->values();

        return Inertia::render('Admin/Dashboard', [
            'summary' => [
                'totalProjects'     => $totalProjects,
                'completedProjects' => $completedProjects,
                'activeProjects'    => $activeProjectsCount,
                'totalBudget'       => $formattedBudget,
                'activeUsers'       => $totalUsers,
                'totalSquads'       => $totalSquads,
                'pendingMilestones' => $pendingMilestones,
            ],
            'allProjects'      => $recentProjects,
            'recentMilestones' => $recentMilestones,
            'recentActivities' => $recentActivities,
        ]);
    
    }
    /**
     * Muestra la vista de chat administrativo.
     */
    public function chat(): Response
    {
        return Inertia::render('Admin/Chat');
    }
    /**
     * Muestra el módulo de soporte para administradores.
     */
    public function support(): Response
    {
        return Inertia::render('Admin/Support');
    }
    /**
     * Muestra el listado general de proyectos 
     */
    public function projects(): Response
    {
        $projects = Project::with([
            'client.user:id,name,last_name',
            'squad' => fn ($query) => $query->withCount('members'),
            'milestones:id,project_id,status,due_date',
        ])
            ->latest('id')
            ->get();

        $statusLabels = [
            'draft'       => 'BORRADOR',
            'open'        => 'PENDIENTE',
            'matched'     => 'ASIGNADO',
            'in_progress' => 'EN PROGRESO',
            'completed'   => 'COMPLETADO',
        ];

        $allProjects = $projects->map(function (Project $project) use ($statusLabels) {
            $totalMilestones = $project->milestones->count();
            $completedMilestones = $project->milestones->where('status', 'completed')->count();

            $progress = $project->status === 'completed'
                ? 100
                : ($totalMilestones > 0 ? (int) round(($completedMilestones / $totalMilestones) * 100) : 0);

            $score = (int) ($project->complexity_score ?? 0);
            $priority = match (true) {
                $score >= 76 => 'CRITICA',
                $score >= 51 => 'ALTA',
                $score >= 26 => 'MEDIA',
                default      => 'BAJA',
            };

            $clientUser = $project->client?->user;
            $clientFullName = trim(($clientUser?->name ?? '') . ' ' . ($clientUser?->last_name ?? ''));

            return [
                'id' => $project->id,
                'name' => mb_strtoupper($project->title ?? 'SIN TÍTULO', 'UTF-8'),
                'client' => $project->client?->company_name ?: ($clientFullName ?: 'Cliente sin nombre'),
                'budget' => $project->budget_range ?? 'N/A',
                'status' => $statusLabels[$project->status] ?? 'DESCONOCIDO',
                'progress' => $progress,
                'team' => $project->squad?->squad_name ?? 'Sin asignar',
                'deadline' => $project->milestones->max('due_date') ?? 'Por definir',
                'members' => $project->squad ? ($project->squad->members_count + 1) : 0,
                'priority' => $priority,
            ];
        });

        return Inertia::render('Admin/Projects', [
            'allProjects' => $allProjects,
        ]);
    }
    /**
     * Lista todos los usuarios registrados en la plataforma.
     */
    public function users(): Response
    {
        $users = User::select('id', 'name', 'last_name', 'email', 'role_id', 'kyc_status', 'created_at')
            ->orderBy('id', 'desc')
            ->get();

        return Inertia::render('Admin/Users', [
            'users' => $users,
        ]);
    }
    /**
     * Crea un nuevo usuario desde el panel de administración.
     */
    public function storeUser(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::create([
            ...$validated,
            'password' => Hash::make('password'),
            'kyc_verified' => $validated['kyc_status'] === 'verified',
            'email_verified_at' => null,
        ]);

        return back()->with('success', __('messages.admin.success.user_created'));
    }

    /**
     * Actualiza los datos de un usuario existente.
     */
    public function updateUser(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        $user->update([
            ...$validated,
            'kyc_verified' => $validated['kyc_status'] === 'verified',
        ]);

        return back()->with('success', __('messages.admin.success.user_updated'));
    }

    /**
     * Elimina un usuario verificando que no tenga compromisos activos ni sea el admin autenticado.
     */
    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return back()->withErrors([
                'error' => __('messages.admin.errors.cannot_delete_self'),
            ]);
        }

        if ($user->hasActiveCommitments()) {
            return back()->withErrors([
                'error' => __('messages.admin.errors.user_has_active_commitments'),
            ]);
        }

        $user->delete();

        return back()->with('success', __('messages.admin.success.user_deleted'));
    }
    /**
     * Muestra la lista de squads registrados para gestión administrativa.
     */
    public function squads(): Response
    {
        $squads = Squad::with(['leader', 'members'])->orderBy('id', 'desc')->get();
        $users = User::select('id', 'name', 'last_name', 'email')->orderBy('name')->get();

        return Inertia::render('Admin/Squads', [
            'squads' => $squads,
            'users'  => $users,
        ]);
    }

    /**
     * Crea un nuevo squad y sincroniza sus miembros.
     */
    public function storeSquad(StoreSquadRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $squad = Squad::create([
            'squad_name'       => $validated['squad_name'],
            'specialty'        => $validated['specialty'],
            'description'      => $validated['description'] ?? null,
            'logo_path'        => $validated['logo_path'] ?? null,
            'reputation_score' => $validated['reputation_score'] ?? 0,
            'leader_user_id'   => $validated['leader_user_id'],
        ]);

        if (!empty($validated['members'])) {
            $squad->members()->sync($validated['members']);
        }

        return back()->with('success', __('messages.admin.success.squad_created'));
    }

    /**
     * Actualiza la información y los miembros de un squad existente.
     */
    public function updateSquad(UpdateSquadRequest $request, Squad $squad): RedirectResponse
    {
        $validated = $request->validated();

        $squad->update([
            'squad_name' => $validated['squad_name'],
            'specialty'=> $validated['specialty'],
            'description' => $validated['description'] ?? $squad->description,
            'logo_path' => $validated['logo_path'] ?? $squad->logo_path,
            'reputation_score' => $validated['reputation_score'] ?? 0,
            'leader_user_id' => $validated['leader_user_id'],
        ]);

        $squad->members()->sync($validated['members'] ?? []);

        return back()->with('success', __('messages.admin.success.squad_updated'));
    }

    /**
     * Elimina un squad verificando que no tenga proyectos o pagos activos.
     */
    public function destroySquad(Squad $squad): RedirectResponse
    {
        if ($squad->hasActiveCommitments()) {
            return back()->withErrors([
                'error' => __('messages.admin.errors.squad_has_active_commitments'),
            ]);
        }

        $squad->members()->detach();
        $squad->delete();

        return back()->with('success', __('messages.admin.success.squad_deleted'));
    }
}
