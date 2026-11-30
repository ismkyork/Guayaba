<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Squad;
use App\Models\User;
use App\Models\ProjectMatch;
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

    // --- Cálculo de Variaciones Instantáneas ---
    // En lugar de comparar contra el mes pasado, comparamos el total actual
    // contra el total que existía justo antes de la última creación/modificación.

    $calcChange = function ($thisMonth, $lastMonth) {
        // Si el valor anterior era 0, mostramos el número absoluto (ej. +1)
        if ($lastMonth == 0) {
            return $thisMonth > 0 ? "+{$thisMonth}" : '0%';
        }
        
        $percent = round((($thisMonth - $lastMonth) / $lastMonth) * 100);
        
        // Si no hubo cambios, mostramos 0%
        if ($percent == 0) return '0%';
        
        return ($percent > 0 ? '+' : '') . $percent . '%';
    };

    // 1. Proyectos (comparando el total actual contra el total de hace 1 segundo antes de la última creación)
    // Simplificación: Restamos 1 al total si el último proyecto se creó hoy
    $lastProject = Project::latest('created_at')->first();
    $prevProjects = ($lastProject && $lastProject->created_at->isToday()) ? $totalProjects - 1 : $totalProjects;
    $projectChange = $calcChange($totalProjects, $prevProjects);

    // 2. Usuarios (igual lógica)
    $lastUser = User::latest('created_at')->first();
    $prevUsers = ($lastUser && $lastUser->created_at->isToday()) ? $totalUsers - 1 : $totalUsers;
    $userChange = $calcChange($totalUsers, $prevUsers);

    // 3. Presupuesto (Hitos) - Aquí sí usamos montos, no cantidades
    $lastMilestone = Milestone::where('status', 'funded')->latest('updated_at')->first();
    $prevBudget = ($lastMilestone && $lastMilestone->updated_at->isToday()) 
        ? $totalBudgetAmount - (float) $lastMilestone->amount 
        : $totalBudgetAmount;
    $budgetChange = $calcChange($totalBudgetAmount, $prevBudget);

    // 4. Completados
    $lastCompleted = Project::where('status', 'completed')->latest('updated_at')->first();
    $prevCompleted = ($lastCompleted && $lastCompleted->updated_at->isToday()) ? $completedProjects - 1 : $completedProjects;
    $completedChange = $calcChange($completedProjects, $prevCompleted);
    // -----------------------------------------------------------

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
            // Nuevas variaciones instantáneas
            'projectChange'     => $projectChange,
            'completedChange'   => $completedChange,
            'budgetChange'      => $budgetChange,
            'userChange'        => $userChange,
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
     * Muestra el listado general de proyectos.
     */
    public function projects(Request $request): Response
    {
        $query = Project::with([
            'client.user:id,name,last_name',
            // Forzamos a que busque el squad sin importar si está aceptado o firmado
            'matches' => function($q) {
                $q->whereIn('status', ['accepted', ProjectMatch::STATUS_CONTRACT_SIGNED])
                  ->with('squad.members');
            },
            'milestones:id,project_id,status,due_date',
        ])->latest('id');

        // 1. Búsqueda por título del proyecto o cliente
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('client.user', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('client', function ($cq) use ($search) {
                      $cq->where('company_name', 'like', "%{$search}%");
                  });
            });
        }

        // 2. Filtro por Estado
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 3. Filtro por Presupuesto
        if ($request->filled('budget_range')) {
            [$filterMin, $filterMax] = array_map('intval', explode('-', $request->budget_range));
            
            $projectMin = "CAST(REGEXP_SUBSTR(budget_range, '[0-9]+', 1, 1) AS UNSIGNED)";
            $projectMax = "NULLIF(CAST(REGEXP_SUBSTR(budget_range, '[0-9]+', 1, 2) AS UNSIGNED), 0)";

            $query->whereRaw("
                {$projectMin} < ?
                AND (
                    {$projectMax} IS NULL
                    OR {$projectMax} > ?
                )
            ", [$filterMax, $filterMin]);
        }

        // 4. Filtro por Miembros (contando el squad asociado)
        if ($request->filled('members')) {
            [$min, $max] = array_map('intval', explode('-', $request->members));
            $query->whereHas('matches.squad', function ($q) use ($min, $max) {
                $q->has('members', '>=', $min)
                  ->has('members', '<=', $max);
            });
        }

        // Paginamos de 10 en 10
        $projects = $query->paginate(10)->withQueryString();

        $statusLabels = [
            'draft'       => 'BORRADOR',
            'open'        => 'PENDIENTE',
            'matched'     => 'ASIGNADO',
            'in_progress' => 'EN PROGRESO',
            'completed'   => 'COMPLETADO',
        ];

        // Mapeamos la colección para el frontend
        $projects->getCollection()->transform(function ($project) use ($statusLabels) {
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

            // Obtenemos el primer match (el squad asignado)
            $match = $project->matches->first();
            $squad = $match ? $match->squad : null;

            return [
                'id' => $project->id,
                'name' => mb_strtoupper($project->title ?? 'SIN TÍTULO', 'UTF-8'),
                'client' => $project->client?->company_name ?: ($clientFullName ?: 'Cliente sin nombre'),
                'budget' => $project->budget_range ?? 'N/A',
                'status_key' => $project->status, // Útil para el filtro
                'status' => $statusLabels[$project->status] ?? 'DESCONOCIDO',
                'progress' => $progress,
                'team' => $squad ? mb_strtoupper($squad->squad_name, 'UTF-8') : 'Sin asignar',
                'deadline' => $project->milestones->max('due_date') ?? 'Por definir',
                'members' => $squad ? ($squad->members->count()) : 0,
                'priority' => $priority,
            ];
        });

        return Inertia::render('Admin/Projects', [
            'allProjects' => $projects,
            'filters'     => $request->only(['search', 'budget_range', 'status', 'members']),
        ]);
    }

    /**
     * Lista todos los usuarios registrados en la plataforma.
     */
    public function users(Request $request): Response
    {
        $query = User::select('id', 'name', 'last_name', 'email', 'role_id', 'kyc_status', 'created_at')
            ->orderBy('id', 'desc');

        // Búsqueda por nombre, apellido o email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtro por Rol
        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        // Filtro por Estado KYC
        if ($request->filled('kyc_status')) {
            $query->where('kyc_status', $request->kyc_status);
        }

        // Paginamos de 10 en 10
        $users = $query->paginate(10)->withQueryString();

        return Inertia::render('Admin/Users', [
            'users' => $users,
            'filters' => $request->only(['search', 'role_id', 'kyc_status']),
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
    public function squads(Request $request): Response
    {
        $query = Squad::with(['leader', 'members'])->orderBy('id', 'desc');

        // Búsqueda por nombre de squad, nombre/apellido del líder o correo del líder
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('squad_name', 'like', "%{$search}%")
                  ->orWhereHas('leader', function ($leaderQuery) use ($search) {
                      $leaderQuery->where('name', 'like', "%{$search}%")
                                  ->orWhere('last_name', 'like', "%{$search}%")
                                  ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filtro por reputación (redondeando .5 hacia abajo como pediste antes)
        if ($request->filled('reputation')) {
            $reputation = (int) $request->reputation;
            $query->whereRaw('ROUND(reputation_score, 0) = ?', [$reputation]);
        }

        // Filtro por cantidad de miembros (mismo rango que en el marketplace)
        if ($request->filled('members')) {
            [$min, $max] = array_map('intval', explode('-', $request->members));
            // Al no tener una columna directa, usamos la relación conCount/has
            $query->has('members', '>=', $min)->has('members', '<=', $max);
        }

        // Paginamos de 10 en 10
        $squads = $query->paginate(10)->withQueryString();

        // Para el modal, seguimos necesitando la lista completa de usuarios
        $users = User::select('id', 'name', 'last_name', 'email')->orderBy('name')->get();

        return Inertia::render('Admin/Squads', [
            'squads' => $squads,
            'users'  => $users,
            'filters' => $request->only(['search', 'reputation', 'members']),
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
