<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Project;
use \App\Models\Skill;
use App\Http\Requests\StoreProjectRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;


class ProjectController extends Controller
{
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $user = Auth::user();

        // Validamos que la relación exista antes de intentar sacar el ID
        if (!$user->clientProfile) {
            return back()->withErrors(['error' => 'Tu perfil de cliente está incompleto o corrupto. Contacta a soporte.']);
        }
        
        $validatedData = $request->validated();

        // Guardamos en la tabla, inyectando el client_id de forma segura desde el backend.
        $project = Project::create([
            'client_id' => $user->clientProfile->id,
            'title' => $validatedData['title'],
            'general_objective' => $validatedData['general_objective'],
            'detailed_requirements' => $validatedData['detailed_requirements'] ?? null,
            'complexity_score' => $validatedData['complexity_score'] ?? null,
            'budget_range' => $validatedData['budget_range'] ?? 'No especificado',
            'status' => $validatedData['status'] ?? 'open',
        ]);

        //  NUEVO: Conectamos las Skills generadas por la IA a la tabla pivote 'project_skill'
        if (!empty($validatedData['suggested_skills'])) {
            // Buscamos los IDs en la base de datos basándonos en los nombres que trajo la IA
            $skillIds = \App\Models\Skill::whereIn('name', $validatedData['suggested_skills'])->pluck('id');
            
            // Sincronizamos las relaciones en la tabla pivote
            $project->skills()->sync($skillIds);
        }

        // Redirigimos al frontend al estilo Inertia
        return redirect()->route('dashboard')
            ->with('success', '¡Proyecto y tecnologías guardadas exitosamente en la base de datos!');
    }
    public function index(Request $request): Response
    {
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

        $projects = $query->latest()->paginate(6)->withQueryString();

        $formattedProjects = $projects->getCollection()->map(function ($project) {
            return [
                'id'                    => $project->id,
                'title'                 => $project->title,
                'general_objective'     => $project->general_objective,
                'objective'             => $project->general_objective ?? 'Sin objetivo definido',
                'detailed_requirements' => $project->detailed_requirements ?? 'Sin requisitos detallados',
                'description'           => $project->detailed_requirements ?? 'Sin requisitos detallados',
                'budget'                => $project->budget_range ?? 'A convenir',
                'budget_range'          => $project->budget_range ?? 'A convenir',
                'company'               => $project->client?->company_name ?? $project->client?->user?->name ?? 'Cliente independiente',
                'clientName'            => $project->client?->user?->name ?? 'Anónimo',
                'industry'              => $project->client?->industry ?? 'Tecnología',
                'status'                => $project->status,
                'created_at'            => $project->created_at,
                'complexity_score'      => $project->complexity_score,
            ];
        });

        $projects->setCollection($formattedProjects);

        return Inertia::render('Developer/MarketPlace', [
            'projects' => $projects,
            'filters' => $request->only(['search', 'complexity_score', 'budget_range']),
        ]);
    }
        public function devProjects(Request $request): Response
    {
        $user = Auth::user();

        // Squad del usuario logueado (líder o miembro) para el fallback del equipo
        $userSquad = \App\Models\Squad::where('leader_user_id', $user->id)->first()
            ?? $user->squads()->first();

        // Proyecto activo asignado al squad del usuario
        $project = null;

        if ($userSquad) {
            $project = Project::query()
                ->whereHas('matches', function ($q) use ($userSquad) {
                    $q->where('squad_id', $userSquad->id)
                      ->where('status', 'accepted');
                })
                ->whereIn('status', ['matched', 'in_progress'])
                ->with(['client.user', 'milestones'])
                ->latest('id')
                ->first();
        }

        if (!$project) {
            return Inertia::render('Developer/Projects', [
                'activeProject' => null,
            ]);
        }

        // Squad asignado al proyecto (fuente de verdad para el equipo)
        $projectSquad = \App\Models\Squad::query()
            ->whereHas('projects', function ($q) use ($project) {
                $q->where('projects.id', $project->id);
            })
            ->first()
            ?? $userSquad;

        $team = [];
        if ($projectSquad) {
            $leader = $projectSquad->leader()->select('id', 'name', 'last_name')->first();
            $members = $projectSquad->members()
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
                $team[] = $formatMember($leader, 'LÍDER TÉCNICO');
            }
            foreach ($members as $m) {
                if ($m->id === ($leader->id ?? null)) continue;
                $team[] = $formatMember($m, 'MIEMBRO');
            }
        }

        // Hitos mapeados a la forma que consume ProjectMilestone.vue
        $milestones = $project->milestones
            ->sortBy(function ($m) {
                return $m->due_date ? Carbon::parse($m->due_date)->timestamp : PHP_INT_MAX;
            })
            ->values()
            ->map(function ($m) {
                return [
                    'id'          => $m->id,
                    'name'        => mb_strtoupper($m->title ?? 'HITO SIN TÍTULO', 'UTF-8'),
                    'description' => $m->description
                                        ? mb_strtoupper($m->description, 'UTF-8')
                                        : 'SIN DESCRIPCIÓN REGISTRADA.',
                    'completed'   => $m->status === 'completed',
                    'date'        => $m->due_date
                                        ? Carbon::parse($m->due_date)->format('d/m/Y')
                                        : 'POR DEFINIR',
                ];
            });

        // Progreso derivado de hitos (mismo criterio que ya usas en clientProjects)
        $totalMilestones = $project->milestones->count();
        $completedMilestones = $project->milestones->where('status', 'completed')->count();
        $progress = $totalMilestones > 0
            ? (int) round(($completedMilestones / $totalMilestones) * 100)
            : 0;

        $clientName = $project->client
            ? ($project->client->company_name ?: optional($project->client->user)->name)
            : 'Cliente no asignado';

        $activeProject = [
            'id'          => $project->id,
            'name'        => mb_strtoupper($project->title ?? 'PROYECTO SIN TÍTULO', 'UTF-8'),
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
            'activeProject' => $activeProject,
        ]);
    }
}