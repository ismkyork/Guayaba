<?php

namespace App\Http\Controllers;

use App\Models\Squad;
use App\Models\SquadInvitation;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSquadRequest;
use App\Http\Requests\UpdateSquadLogoRequest;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Requests\UpdateSquadRequest;
use App\Models\SquadProject;

class SquadController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // 1. Equipos que el usuario administra
        // withCount con closure: cuenta SOLO miembros reales, excluyendo al líder
        // aunque el líder esté registrado en la tabla pivot squad_user.
        $managedSquads = Squad::where('leader_user_id', $user->id)
            ->withCount(['members' => function ($q) use ($user) {
                $q->where('users.id', '!=', $user->id);
            }])
            ->get()
            ->map(function ($squad) {
                $pendingRequests = SquadInvitation::where('squad_id', $squad->id)
                                    ->where('status', 'pending')
                                    ->count();

                return [
                    'id'               => $squad->id,
                    'squad_name'       => $squad->squad_name,
                    'description'      => $squad->description,
                    'status'           => 'Activo',
                    // members_count ya excluye al líder (gracias al closure),
                    // así que +1 lo vuelve a incluir correctamente en el total.
                    'members_count'    => $squad->members_count + 1,
                    'max_members'      => 5,
                    'pending_funds'    => '0.00',
                    'pending_requests' => $pendingRequests,
                    'logo_url'         => $squad->logo_path ? asset('storage/squads/' . $squad->logo_path) : null,
                ];
            })->toArray();

        // 2. Equipos a los que pertenece (excluyendo los que lidera,
        // para evitar que un squad aparezca duplicado si el líder está en squad_user)
        $memberSquads = $user->squads()
            ->where('leader_user_id', '!=', $user->id)
            ->with('leader')
            ->withCount(['members' => function ($q) use ($user) {
                $q->where('users.id', '!=', $user->id);   // excluye al líder del conteo
            }])
            ->get()
            ->map(function ($squad) use ($user) {
                return [
                    'id'            => $squad->id,
                    'squad_name'    => $squad->squad_name,
                    'leader_name'   => $squad->leader ? $squad->leader->name : 'Desconocido',
                    'role'          => 'Miembro',
                    'pending_tasks' => 0, // Dato mockeado para el frontend
                    'logo_url'      => $squad->logo_path ? asset('storage/squads/' . $squad->logo_path) : null,
                    // Nuevos campos para mostrar el conteo de miembros
                    'members_count' => $squad->members_count + 1, // +1 incluye al líder
                    'max_members'   => 5,
                ];
            })->toArray();

        // Enviamos los datos a Vue
        return Inertia::render('Developer/Squads/Index', [
            'managedSquads' => $managedSquads,
            'memberSquads'  => $memberSquads,
        ]);
    }

    // 2. Muestra el formulario de creación
    public function create()
    {
        $user = Auth::user();

        // CANDADO 1 (Identidad): ¿Está verificado por Didit?
        if (!$user->kyc_verified) {
            abort(403, 'Acceso denegado: Debes ser un Programador y tener tu identidad (KYC) verificada para poder crear un equipo.');
        }

        // CANDADO 2 (Regla de negocio): ¿Ya lidera un equipo?
        if (Squad::where('leader_user_id', $user->id)->exists()) {
            return redirect()->route('squads.index')
                            ->withErrors(['error' => 'Ya eres líder de un equipo. No puedes crear otro.']);
        }

        return Inertia::render('Developer/Squads/Create');
    }

    // 3. Guarda el equipo
    public function store(StoreSquadRequest $request): RedirectResponse
    {
        $user = $request->user();

        // CANDADO 1 (Postman/Insomnia Hack): Por si se saltan el formulario e inyectan el POST
        if (!$user->kyc_verified) {
            abort(403, 'Operación rechazada: Tu cuenta no ha pasado la verificación KYC.');
        }

        // CANDADO 2: Verificación de liderazgo
        if ($user->ledSquad()->exists()) {
            return redirect()->route('squads.index')
                ->withErrors(['error' => 'Operación no permitida. Ya eres líder de un escuadrón.']);
        }
        
        // Obtenemos todos los campos validados del StoreSquadRequest
        $validated = $request->validated();

        // Si envían un archivo de imagen en 'logo', lo guardamos en el disco 'squads'
        $logoPath = $request->hasFile('logo')
            ? $request->file('logo')->store('/', 'squads')
            : ($validated['logo_path'] ?? null);

        // Creamos el equipo usando Eloquent...
        $squad = Squad::create([
            'leader_user_id' => $user->id,
            'squad_name'     => $request->squad_name,
            'specialty'      => $request->specialty,
            'description'    => $validated['description'] ?? null,
            'logo_path'      => $logoPath,
        ]);

        return redirect()->route('squads.edit', $squad->id)
                         ->with('success', 'Squad creado exitosamente.');
    }
    /**
     * Actualiza la información editable del escuadrón (biografía, nombre o especialidad).
     */
    public function update(UpdateSquadRequest $request, Squad $squad): RedirectResponse
    {
        $squad->update($request->validated());

        return back()->with('success', __('messages.squads.updated'));
    }
    // Actualiza el logo del equipo
    public function updateLogo(UpdateSquadLogoRequest $request, Squad $squad)
    {
        // Elimina el logo viejo
        if ($squad->logo_path) {
            Storage::disk('squads')->delete($squad->logo_path);
        }
        // Almacenamiento en disco
        $ruta = $request->file('logo')->store('/', 'squads');

        // Sincroniza con la bdd
        $squad->update(['logo_path' => $ruta]);

        return back()->with('success', __('messages.squads.logo_updated'));
    }

    // Construye los datos del perfil del escuadrón aplicando restricciones Freemium al portafolio.
    private function buildSquadViewData(Squad $squad, bool $isLeader, ?User $viewer = null): array
    {
        $leader = $squad->leader()
            ->select('users.id', 'users.name', 'users.last_name', 'users.email')
            ->first();

        if ($leader) {
            $leader->avatar = mb_strtoupper(mb_substr($leader->name ?? 'U', 0, 1, 'UTF-8'), 'UTF-8');
        }

        $members = $squad->members()
            ->where('users.id', '!=', $squad->leader_user_id)
            ->select('users.id', 'users.name', 'users.last_name', 'users.email', 'squad_user.created_at')
            ->get()
            ->map(function ($m) {
                $m->avatar = mb_strtoupper(mb_substr($m->name ?? 'U', 0, 1, 'UTF-8'), 'UTF-8');
                return $m;
            });

        $pendingInvitations = SquadInvitation::where('squad_id', $squad->id)
            ->where('status', 'pending')
            ->get();

        // Regla Freemium: Si quien consulta es un Cliente con plan 'esencial',
        // restringimos la consulta del portafolio a únicamente 1 proyecto destacado.
        $isRestrictedClient = $viewer
            && $viewer->role?->name === 'client'
            && !($viewer->clientProfile && $viewer->clientProfile->isPro());

        $portfolioQuery = $squad->portfolioProjects()->latest('id');

        if ($isRestrictedClient) {
            $portfolioQuery->take(1);
        }

        $portfolio = $portfolioQuery->get();

        return [
            'squad'    => $squad,
            'leader'    => $leader,
            'members'  => $members,
            'isLeader'   => $isLeader,
            'pendingInvitations' => $pendingInvitations,
            'logo_url'  => $squad->logo_path ? asset('storage/squads/' . $squad->logo_path) : null,
            'portfolio' => $portfolio,
            'isPortfolioRestricted' => $isRestrictedClient,
            'isSquadPro' => $squad->isPro(),
        ];
    }

    // Muestra el perfil público del escuadrón
    public function show(Request $request, Squad $squad): Response
    {
       /** @var User $user */
        $user = $request->user();
        $isLeader = $squad->leader_user_id === $user->id;

        return Inertia::render('Developer/Squads/Show', $this->buildSquadViewData($squad, $isLeader, $user));
    }
    
    // Muestra la vista de administración del escuadrón exclusivamente para su líder.
    public function edit(Request $request, Squad $squad): Response
    {
        /** @var User $user */
        $user = $request->user();
        abort_if($squad->leader_user_id !== $user->id, 403, 'Acceso denegado. Solo el líder puede administrar este equipo.');

        return Inertia::render('Developer/Squads/Show', $this->buildSquadViewData($squad, true, $user));
    }
    /**
     * Registra un nuevo proyecto con su enlace en el portafolio del escuadrón (solo líder).
     */
    public function storePortfolioProject(Request $request, Squad $squad): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        abort_if($squad->leader_user_id !== $user->id, 403, __('messages.squads.only_leader_manage'));

        // Regla Freemium: El Plan Esencial permite máximo 1 proyecto en el portafolio; el Plan Pro es ilimitado
        if (!$squad->isPro() && $squad->portfolioProjects()->count() >= 1) {
            return back()->withErrors([
                'live_url' => __('messages.squads.portfolio_limit_esencial'),
            ]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'live_url' => ['required', 'url', 'max:500'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $squad->portfolioProjects()->create([
            'title' => $validated['title'],
            'live_url' => $validated['live_url'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', __('messages.squads.portfolio_added'));
    }

    /**
     * Elimina un proyecto del portafolio del escuadrón (solo líder).
     */
    public function destroyPortfolioProject(Request $request, Squad $squad, SquadProject $squadProject): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        abort_if($squad->leader_user_id !== $user->id, 403, __('messages.squads.only_leader_manage'));
        abort_if($squadProject->squad_id !== $squad->id, 404);

        $squadProject->delete();

        return back()->with('success', __('messages.squads.portfolio_deleted'));
    }

}