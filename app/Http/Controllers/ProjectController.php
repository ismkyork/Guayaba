<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Squad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Milestone;
use App\Models\ProjectMatch;

class ProjectController extends Controller
{
    /**
     * Registra un nuevo proyecto aplicando las restricciones del modelo Freemium según el plan del cliente.
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $clientProfile = $user->clientProfile;

        // Validamos que la relación exista antes de asociar el proyecto
        if (!$clientProfile) {
            return back()->withErrors([
                'error' => __('messages.project.errors.corrupt_client_profile'),
            ]);
        }
        
        $validatedData = $request->validated();

        // Regla Freemium: solo los clientes Pro pueden publicar requisitos técnicos detallados;
        // en el plan Esencial se guarda null para mantener la publicación genérica
        $detailedRequirements = $clientProfile->isPro()
            ? ($validatedData['detailed_requirements'] ?? null)
            : null;

        // Ejecutamos la creación del proyecto y el enlace de tecnologías dentro de una transacción
        DB::transaction(function () use ($clientProfile, $validatedData, $detailedRequirements) {
            $project = Project::create([
                'client_id' => $clientProfile->id,
                'title' => $validatedData['title'],
                'general_objective' => $validatedData['general_objective'],
                'detailed_requirements' => $detailedRequirements,
                'complexity_score' => $validatedData['complexity_score'] ?? null,
                'budget_range' => $validatedData['budget_range'] ?? 'No especificado',
                'status' => $validatedData['status'] ?? 'open',
            ]);

            // Asociamos las habilidades sugeridas existentes en la tabla pivote 'project_skill'
            if (!empty($validatedData['suggested_skills'])) {
                    $skillIds = Skill::whereIn('name', $validatedData['suggested_skills'])->pluck('id');
                    $project->skills()->sync($skillIds);
                }
        });

        // Redirigimos al panel principal enviando mensaje flash de confirmación a Inertia
        return redirect()->route('dashboard')
            ->with('success', __('messages.project.success.created'));
    }

    /**
     * Muestra el listado paginado de proyectos abiertos en el Marketplace con filtros de búsqueda.
     */
    public function index(Request $request): Response
    {
        // Consulta base: proyectos abiertos con carga anticipada (eager loading) del cliente para evitar consultas N+1
        $query = Project::query()
            ->with(['client.user:id,name,last_name', 'client'])
            ->where('status', 'open');

        // Filtro de búsqueda por título u objetivo
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('general_objective', 'like', "%{$search}%");
            });
        }

        // Filtro por complejidad
        if ($request->filled('complexity_score')) {
            $complexity = $request->complexity_score;
            if (str_contains($complexity, '-')) {
                [$min, $max] = explode('-', $complexity);
                $query->whereBetween('complexity_score', [(int)$min, (int)$max]);
            } else {
                $query->where('complexity_score', (int)$complexity);
            }
        }

        // Filtro por presupuesto (rangos semiabiertos [min, max) para evitar solapamientos)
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
        // Priorizamos clientes Pro mediante el scope del modelo, ordenamos del más reciente al más antiguo
        $projects = $query->prioritizeProClients()->latest()->paginate(6)->withQueryString();

        // Transformamos la colección al formato esperado por la vista del Marketplace
        $formattedProjects = $projects->getCollection()->map(function ($project) {
            $noRequirements = __('messages.project.fallbacks.no_requirements');
            $toBeAgreed = __('messages.project.fallbacks.to_be_agreed');

            return [
                'id'                    => $project->id,
                'title'                 => $project->title,
                'general_objective'     => $project->general_objective,
                'objective'             => $project->general_objective ?? __('messages.project.fallbacks.no_objective'),
                'detailed_requirements' => $project->detailed_requirements ?? $noRequirements,
                'description'           => $project->detailed_requirements ?? $noRequirements,
                'budget'                => $project->budget_range ?? $toBeAgreed,
                'budget_range'          => $project->budget_range ?? $toBeAgreed,
                'company'               => $project->client?->company_name ?? $project->client?->user?->name ?? __('messages.project.fallbacks.independent_client'),
                'clientName'            => $project->client?->user?->name ?? __('messages.project.fallbacks.anonymous'),
                'industry'              => $project->client?->industry ?? __('messages.project.fallbacks.default_industry'),
                'status'                => $project->status,
                'created_at'            => $project->created_at,
                'complexity_score'      => $project->complexity_score,
            ];
        });

        // Reemplazamos la colección interna del paginador sin perder los metadatos de paginación
        $projects->setCollection($formattedProjects);

        return Inertia::render('Developer/MarketPlace', [
            'projects' => $projects,
            'filters' => $request->only(['search', 'complexity_score', 'budget_range']),
        ]);


    /**
     * Muestra el detalle del proyecto seleccionado y el listado de proyectos activos
     * de todos los squads donde el desarrollador es líder o miembro.
     */
    }
        public function devProjects(Request $request): Response
    {   
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Obtenemos en una sola consulta todos los IDs de squads donde el usuario es líder o miembro
        $userSquadIds = Squad::query()
            ->where('leader_user_id', $user->id)
            ->orWhereHas('members', fn ($query) => $query->where('users.id', $user->id))
            ->pluck('id');

        // Si el desarrollador no pertenece a ningún squad, devolvemos la vista en estado vacío
        if ($userSquadIds->isEmpty()) {
            return Inertia::render('Developer/Projects', [
                'activeProject'     => null,
                'availableProjects' => [],
            ]);
        }

        // Traemos todos los proyectos activos vinculados a cualquiera de los squads del usuario
        $projects = Project::query()
            ->whereHas('matches', function ($query) use ($userSquadIds) {
                $query->whereIn('squad_id', $userSquadIds)
                    ->where('status', ProjectMatch::STATUS_CONTRACT_SIGNED);
            })
            ->whereIn('status', ['matched', 'in_progress'])
            ->with([
                'client.user:id,name,last_name',
                'milestones',
                'matches' => function ($query) use ($userSquadIds) {
                    $query->whereIn('squad_id', $userSquadIds)
                        ->where('status', ProjectMatch::STATUS_CONTRACT_SIGNED)
                        ->with('squad:id,squad_name,leader_user_id');
                },
            ])
            ->latest('id')
            ->get();
        
        if ($projects->isEmpty()) {
            return Inertia::render('Developer/Projects', [
                'activeProject'     => null,
                'availableProjects' => [],
            ]);
        }

        // Opciones para el selector de proyectos en el frontend (Proyecto + Squad asignado)
        $availableProjects = $projects->map(function (Project $item): array {
            $squadName = $item->matches->first()?->squad?->squad_name ?? 'Sin squad';

            return [
                'id' => $item->id,
                'name'  => mb_strtoupper($item->title ?? 'PROYECTO SIN TÍTULO', 'UTF-8'),
                'squad_name' => mb_strtoupper($squadName, 'UTF-8'),
            ];
        })->values();

        // Elegimos el proyecto pedido por ?project=ID solo si pertenece al usuario; si no, el más reciente
        $requestedProjectId = $request->integer('project');
        $project = $requestedProjectId
            ? ($projects->firstWhere('id', $requestedProjectId) ?? $projects->first())
            : $projects->first();

        // Cargamos líder y miembros únicamente del squad dueño del proyecto seleccionado
        $projectSquad = $project->matches->first()?->squad;
        $team = [];

        if ($projectSquad) {
            $projectSquad->load([
                'leader:id,name,last_name',
                'members' => fn ($query) => $query->select('users.id', 'users.name', 'users.last_name'),
            ]);

            $formatMember = function ($member, string $roleLabel): array {
                $fullName = trim(($member->name ?? '') . ' ' . ($member->last_name ?? ''));

                return [
                    'id'     => $member->id,
                    'name'   => $fullName ?: 'Sin nombre',
                    'role'   => $roleLabel,
                    'avatar' => mb_strtoupper(mb_substr($member->name ?? 'U', 0, 1, 'UTF-8'), 'UTF-8'),
                ];
            };

            if ($projectSquad->leader) {
                $team[] = $formatMember($projectSquad->leader, 'LÍDER TÉCNICO');
            }

            foreach ($projectSquad->members as $member) {
                // Evitamos duplicar al líder si también existe como registro en la tabla pivote squad_user
                if ($member->id === ($projectSquad->leader?->id)) {
                    continue;
                }
                $team[] = $formatMember($member, 'MIEMBRO');
            }
        }

        // Ordenamos y formateamos los hitos por fecha de entrega
        $milestones = $project->milestones
            ->sortBy(fn ($m) => $m->due_date ? Carbon::parse($m->due_date)->timestamp : PHP_INT_MAX)
            ->values()
            ->map(fn ($m): array => [
                'id'          => $m->id,
                'name'        => mb_strtoupper($m->title ?? 'HITO SIN TÍTULO', 'UTF-8'),
                'description' => $m->description
                    ? mb_strtoupper($m->description, 'UTF-8')
                    : 'SIN DESCRIPCIÓN REGISTRADA.',
                'status'      => $m->status,
                'amount'      => $m->amount,    
                'completed'   => $m->status === Milestone::STATUS_COMPLETED,
                'date'        => $m->due_date
                    ? Carbon::parse($m->due_date)->format('d/m/Y')
                    : 'POR DEFINIR',
            ]);

        // Calculamos el porcentaje de avance del proyecto a partir de los hitos completados
        $totalMilestones = $project->milestones->count();
        $completedMilestones = $project->milestones->where('status', Milestone::STATUS_COMPLETED)->count();
        $progress = $totalMilestones > 0
            ? (int) round(($completedMilestones / $totalMilestones) * 100)
            : 0;

        $clientName = $project->client
            ? ($project->client->company_name ?: optional($project->client->user)->name)
            : 'Cliente no asignado';
        // Consolidamos toda la ficha del proyecto activo para el panel del desarrollador
       $activeProject = [
            'id'          => $project->id,
            'name'        => mb_strtoupper($project->title ?? 'PROYECTO SIN TÍTULO', 'UTF-8'),
            'squad_name'  => mb_strtoupper($projectSquad?->squad_name ?? 'SIN ASIGNAR', 'UTF-8'),
            'client'      => mb_strtoupper($clientName ?? 'DESCONOCIDO', 'UTF-8'),
            'budget'      => $project->budget_range ? '$' . $project->budget_range : 'A CONVENIR',
            'description' => $project->general_objective
                ? mb_strtoupper($project->general_objective, 'UTF-8')
                : 'SIN DESCRIPCIÓN REGISTRADA.',
            'progress'    => $progress,
            'milestones'  => $milestones,
            'team'        => $team,
        ];

        return Inertia::render('Developer/Projects', [
            'activeProject'     => $activeProject,
            'availableProjects' => $availableProjects,
        ]);
    }
    /**
     * Muestra el detalle de un proyecto específico o redirige al listado según el rol del usuario.
     */
    public function show(Request $request, Project $project): Response|RedirectResponse
    {
        $user = $request->user();

        // Si quien entra es un cliente que no es dueño del proyecto, lo bloqueamos redirigiéndolo a su panel
        if ($user->role?->name === 'client') {
            $clientProfileId = $user->clientProfile?->id;

            if (!$clientProfileId || (int) $project->client_id !== (int) $clientProfileId) {
                return redirect()->route('client.projects');
            }
        }
        // Cargamos las relaciones necesarias para el detalle del proyecto
        $project->load(['client.user', 'skills', 'milestones']);
        $isClientPro = $project->client && $project->client->isPro();

        return Inertia::render('Developer/ProjectDetail', [
            'project' => [
                'id'   => $project->id,
                'title' => $project->title,
                'general_objective' => $project->general_objective,
                // Regla Freemium: Solo mostramos el despliegue técnico completo si el cliente es Pro
                'detailed_requirements' => $isClientPro
                    ? $project->detailed_requirements
                    : __('messages.project.freemium.protected_requirements'),
                'budget_range'  => $project->budget_range,
                'complexity_score'  => $project->complexity_score,
                'status' => $project->status,
                'skills' => $project->skills,
                'milestones'  => $project->milestones,
            ],
        ]);
    }
}