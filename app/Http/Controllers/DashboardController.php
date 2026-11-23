<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\Squad;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;


class DashboardController extends Controller
{
    // Recibe al usuario justo después del Login y lo redirige
    public function index(Request $request)
    {
     
        $role = $request->user()->role?->name ?? null;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'squad_member') {
            
            return redirect()->route('dev.dashboard');
        }

        if ($role === 'client') {
            return redirect()->route('client.dashboard');
        }

        abort(403, 'No tienes un rol asignado.');
    }

//---------------------------------------------ADMIN--------------------------------------------------
    //jesuy y fer ponganle estos nombres a las vista

     public function adminChat()
    {
        return Inertia::render('Admin/Chat');
    }

    public function adminDashboard()
    {
        return Inertia::render('Admin/Dashboard');
    }

   /**
     * Muestra el listado general de proyectos para el administrador con datos reales mediante Eloquent.
     */
    public function adminProjects(): \Inertia\Response
    {
       // 1. Cargamos los proyectos con sus relaciones reales usando Eloquent (Eager Loading)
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
        // 2. Transformamos cada proyecto calculando progreso, miembros y prioridad reales
        $allProjects = $projects->map(function (Project $project) use ($statusLabels) {
            $totalMilestones = $project->milestones->count();
            $completedMilestones = $project->milestones->where('status', 'completed')->count();

            // Calculamos el progreso real basado en sus hitos (o 100% si el proyecto ya cerró)
            $progress = $project->status === 'completed'
                ? 100
                : ($totalMilestones > 0 ? (int) round(($completedMilestones / $totalMilestones) * 100) : 0);

            // Determinamos la prioridad real según el puntaje de complejidad técnica (complexity_score)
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
                'client'   => $project->client?->company_name ?: ($clientFullName ?: 'Cliente sin nombre'),
                'budget'   => $project->budget_range ?? 'N/A',
                'status'   => $statusLabels[$project->status] ?? 'DESCONOCIDO',
                'progress' => $progress,
                'team'     => $project->squad?->squad_name ?? 'Sin asignar',
                'deadline' => $project->milestones->max('due_date') ?? 'Por definir',
                'members'  => $project->squad ? ($project->squad->members_count + 1) : 0,
                'priority' => $priority,
            ];
        });

        return Inertia::render('Admin/Projects', [
            'allProjects' => $allProjects
        ]);
    }

    public function adminSupport()
    {
        return Inertia::render('Admin/Support');
    }

    public function adminUsers()
    {
        // Traemos todos los usuarios ordenados por el más reciente
        $users = User::select('id', 'name', 'last_name', 'email', 'role_id', 'kyc_status', 'created_at')
                     ->orderBy('id', 'desc')
                     ->get();

        // Le enviamos esos datos a la vista de Vue
        return Inertia::render('Admin/Users', [
            'users' => $users
        ]);
    }

    /**
     * ADMIN Crear un nuevo usuario
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            'email' => 'required|email|max:254|unique:users,email',
            'role_id' => 'required|integer|in:1,2,3',
            'kyc_status' => 'required|string|in:none,pending,verified,rejected',
        ]);

        User::create([
            'name' => $validated['name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make('password'),
            'role_id' => $validated['role_id'],
            'kyc_status' => $validated['kyc_status'],
            'kyc_verified' => $validated['kyc_status'] === 'verified',
            'email_verified_at' => null,
        ]);

        return back();
    }

    /**
     * Actualiza los datos de un usuario desde el panel de Admin
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            // El unique ignora el ID del usuario actual para que no dé error de "correo ya en uso"
            'email' => 'required|email|max:254|unique:users,email,' . $user->id,
            'role_id' => 'required|integer|in:1,2,3',
            'kyc_status' => 'required|string|in:none,pending,verified,rejected',
        ]);

        $user->update($validated);

        // Inertia recarga la tabla mágicamente por detrás
        return back(); 
    }

    /**
     * Elimina un usuario verificando que no tenga compromisos activos.
     */
    public function destroyUser(User $user)
    {
        if (Auth::id() === $user->id) {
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

        return back();
    }
    
    /**
     * ADMIN Muestra la lista de squads
     */
    public function adminSquads()
    {
        $squads = Squad::with(['leader', 'members'])->orderBy('id', 'desc')->get();
        $users = User::select('id', 'name', 'last_name', 'email')->orderBy('name')->get();

        return Inertia::render('Admin/Squads', [
            'squads' => $squads,
            'users' => $users,
        ]);
    }

    /**
     * ADMIN Crear un nuevo squad
     */
    public function storeSquad(Request $request)
    {
        $validated = $request->validate([
            'squad_name' => 'required|string|max:255|unique:squads',
            'specialty' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'logo_path' => 'nullable|string|max:255',
            'reputation_score' => 'nullable|numeric|min:0|max:5',
            'leader_user_id' => 'required|exists:users,id',
            'members' => 'nullable|array',
            'members.*' => 'exists:users,id',
        ]);

        $squad = Squad::create([
            'squad_name' => $validated['squad_name'],
            'specialty' => $validated['specialty'],
            'description' => $validated['description'] ?? null,
            'logo_path' => $validated['logo_path'] ?? null,
            'reputation_score' => $validated['reputation_score'] ?? 0,
            'leader_user_id' => $validated['leader_user_id'],
        ]);

        if (!empty($validated['members'])) {
            $squad->members()->sync($validated['members']);
        }

        return back();
    }

    /**
     * ADMIN Actualizar un squad
     */
    public function updateSquad(Request $request, Squad $squad)
    {
        $validated = $request->validate([
            'squad_name' => 'required|string|max:255|unique:squads,squad_name,' . $squad->id,
            'specialty' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'logo_path' => 'nullable|string|max:255',
            'reputation_score' => 'nullable|numeric|min:0|max:5',
            'leader_user_id' => 'required|exists:users,id',
            'members' => 'nullable|array',
            'members.*' => 'exists:users,id',
        ]);

        $squad->update([
            'squad_name' => $validated['squad_name'],
            'specialty' => $validated['specialty'],
            'description' => $validated['description'] ?? $squad->description,
            'logo_path' => $validated['logo_path'] ?? $squad->logo_path,
            'reputation_score' => $validated['reputation_score'] ?? 0,
            'leader_user_id' => $validated['leader_user_id'],
        ]);

        // Sincronizar miembros (relación many-to-many)
        $squad->members()->sync($validated['members'] ?? []);

        return back();
    }

    /**
     * ADMIN Eliminar un squad verificando que no tenga proyectos o pagos activos.
     */
    public function destroySquad(Squad $squad)
    {
        if ($squad->hasActiveCommitments()) {
            return back()->withErrors([
                'error' => __('messages.admin.errors.squad_has_active_commitments'),
            ]);
        }

        $squad->members()->detach();
        $squad->delete();

        return back();
    }

//---------------------------------------------DEV--------------------------------------------------
    public function devProjects()
    {
        return app(ProjectController::class)->devProjects(request());
    }

    public function devSupport()
    {
        return Inertia::render('Developer/Support');
    }

    public function devChat()
    {
        return Inertia::render('Developer/Chat');
    }

    public function devMarketplace()
    {
        // El ProjectController ya tiene el método index con paginación
        // Redirigimos al ProjectController para que maneje la paginación
        return app(ProjectController::class)->index(request());
    }

    public function devDashboard(Request $request) 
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

            $formatMember = function ($m, $roleLabel) {
                $fullName = trim(($m->name ?? '') . ' ' . ($m->last_name ?? ''));
                return [
                    'id'     => $m->id,
                    'name'   => $fullName ?: 'Sin nombre',
                    'role'   => $roleLabel,
                    'avatar' => mb_strtoupper(mb_substr($m->name ?? 'U', 0, 1, 'UTF-8'), 'UTF-8'),
                ];
            };

            if ($leader) {
                $squadMembers[] = $formatMember($leader, 'LÍDER TÉCNICO');
            }
            foreach ($members as $m) {
                if ($m->id === ($leader->id ?? null)){
                    continue;
                }
                $squadMembers[] = $formatMember($m, 'MIEMBRO');
            }
        }

        // Proyecto activo real del squad actual (el más reciente en progreso o asignado)
        $activeProject = null;

        if ($currentSquad) {
            $project = Project::query()
                ->whereHas('matches', function ($q) use ($currentSquad) {
                    $q->where('squad_id', $currentSquad->id)
                    ->where('status', 'accepted');
                })
                ->whereIn('status', ['matched', 'in_progress'])
                ->with(['client', 'milestones'])
                ->latest('id')
                ->first();

            if ($project) {
                // El progreso se deja como mock hasta definir el sistema de milestones
                $clientName = $project->client
                    ? ($project->client->company_name ?: optional($project->client->user)->name)
                    : 'Cliente no asignado';

                // Progreso real derivado de hitos completados (mismo criterio que en devProjects)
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
            'managedSquadId' => $managedSquad ? $managedSquad->id : null,
            'squadMembers'   => $squadMembers,
            'isSquadLeader'  => $isLeader,
            'activeProject'  => $activeProject,
            // Regla Freemium: Enviamos las capacidades del plan del equipo (ej. show_ads: true/false)
            'planCapabilities' => $currentSquad ? $currentSquad->getPlanCapabilities() : [
                'plan_type' => Squad::PLAN_ESENCIAL,
                'is_pro' => false,
                'show_ads' => true,
                'featured_visibility' => false,
            ],
        ]);
    }

//---------------------------------------CLIENT--------------------------------------------------------
    public function clientDashboard()
    {
        return Inertia::render('Client/Dashboard');
    }

    public function clientProjects()
    {
        /** @var User $user */
        $user = Auth::user();

       
        $projects = $user->projects()
            ->with(['skills', 'Squad', 'milestones'])
            ->latest('projects.created_at')
            ->get()
            ->map(function ($project) {
                // Cálculo matemático de progreso real según hitos
                $totalMilestones = $project->milestones->count();
                $completedMilestones = $project->milestones->where('status', 'completed')->count();
                
                $progressPercentage = $totalMilestones > 0 
                    ? (int) round(($completedMilestones / $totalMilestones) * 100) 
                    : 0;

                // Buscamos el hito que está en curso o pendiente más próximo
                $nextMilestone = $project->milestones
                    ->where('status', '!=', 'completed')
                    ->sortBy('due_date')
                    ->first();

                // Obtenemos el squad asignado si existe
                $squad = $project->Squad;

                // Formato de fecha real (del próximo hito o de creación)
                $dueDate = ($nextMilestone && $nextMilestone->due_date) 
                    ? Carbon::parse($nextMilestone->due_date)->format('d/m/Y') 
                    : 'POR DEFINIR';

                // Título del próximo hito real
                $milestoneText = $nextMilestone 
                    ? mb_strtoupper($nextMilestone->title, 'utf-8') 
                    : ($totalMilestones > 0 ? 'TODOS LOS HITOS COMPLETADOS' : 'SIN HITOS ASIGNADOS');

                // Mapeo limpio de los estados oficiales del Enum de la migración
                $statusLabels = [
                    'open'        => 'ABIERTO',
                    'matched'     => 'SQUAD ASIGNADO',
                    'in_progress' => 'EN DESARROLLO',
                    'completed'   => 'COMPLETADO',
                ];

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
            });

        return Inertia::render('Client/Projects', [
            'projects' => $projects,
        ]);
    }

    public function clientCreateProject()
    {
        return Inertia::render('Client/CreateProject');
    }

    public function clientSupport()
    {
        return Inertia::render('Client/Support');
    }

    public function clientChat()
    {
        return Inertia::render('Client/Chat');
    }

    /**
     * Muestra el catálogo de escuadrones para el cliente posicionando primero a los Squads con Plan Pro.
     */
    public function clientMarketplace(Request $request)
    {
        $completedProjectsQuery = DB::table('project_matches')
            ->join('projects', 'project_matches.project_id', '=', 'projects.id')
            ->whereColumn('project_matches.squad_id', 'squads.id')
            ->where('project_matches.status', 'accepted')
            ->where('projects.status', 'completed')
            ->selectRaw('count(*)');

        $query = Squad::query()
            ->select('squads.*')
            ->with(['leader'])
            ->withCount('members')
            ->selectSub($completedProjectsQuery, 'completed_projects_count');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('squad_name', 'like', "%{$search}%")
                ->orWhere('specialty', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filtro por reputación (1 a 5, redondeando .5 hacia arriba)
        if ($request->filled('reputation')) {
            $reputation = (int) $request->reputation;

            $query->whereRaw(
                'ROUND(reputation_score, 0) = ?',
                [$reputation]
            );
        }

        // Filtro por proyectos completados
        if ($request->filled('completed_projects')) {
            [$min, $max] = array_map('intval', explode('-', $request->completed_projects));

            $query->havingRaw('completed_projects_count BETWEEN ? AND ?', [$min, $max]);
        }

        // Filtro por miembros
        if ($request->filled('members')) {
            [$min, $max] = array_map('intval', explode('-', $request->members));

            $query->havingRaw('members_count BETWEEN ? AND ?', [$min, $max]);
        }

        if ($request->filled('plan_type')) {
            $query->where('plan_type', $request->plan_type);
        }

        $squadsPaginator = $query
            ->prioritizePro()
            ->paginate(6)
            ->withQueryString();

        $squadsPaginator->getCollection()->transform(function ($squad) {
            return [
                'id'                => $squad->id,
                'name'              => $squad->squad_name,
                'plan_type'         => $squad->plan_type ?? Squad::PLAN_ESENCIAL,
                'isPro'             => $squad->isPro(),
                'leader'            => $squad->leader
                                        ? $squad->leader->name . ' ' . $squad->leader->last_name
                                        : 'Sin Líder',
                'specialty'         => $squad->specialty,
                'reputation'        => (int) round($squad->reputation_score),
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
        $user = Auth::user();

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