<?php

namespace App\Http\Controllers;

use App\Models\Squad;
use App\Models\SquadInvitation;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSquadRequest;
use App\Http\Requests\UpdateSquadLogoRequest;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SquadController extends Controller
{
  public function index(Request $request)
    {
        $user = $request->user();

        // 1. Equipos que el usuario administra
        // Usamos Eloquent. 
        $managedSquads = Squad::where('leader_user_id', $user->id)
            ->withCount('members') // Usa la relación members() del modelo Squad
            ->get()
            ->map(function ($squad) {
               
                $pendingRequests = \App\Models\SquadInvitation::where('squad_id', $squad->id)
                                    ->where('status', 'pending')
                                    ->count();

                return [
                    'id'               => $squad->id,
                    'squad_name'       => $squad->squad_name,
                    'status'           => 'Activo',
                    'members_count'    => $squad->members_count + 1, // +1 para incluir al líder
                    'max_members'      => 5,
                    'pending_funds'    => '0.00',
                    'pending_requests' => $pendingRequests,
                    'logo_url'         => $squad->logo_path ? asset('storage/squads/' . $squad->logo_path) : null,
                ];
            })->toArray();

        // 2. Equipos a los que pertenece
        $memberSquads = $user->squads()->with('leader')->get()->map(function ($squad) {
            return [
                'id'            => $squad->id,
                'squad_name'    => $squad->squad_name,
                'leader_name'   => $squad->leader ? $squad->leader->name : 'Desconocido',
                'role'          => 'Miembro',
                'pending_tasks' => 0, // Dato mockeado para el frontend
                'logo_url'      => $squad->logo_path ? asset('storage/squads/' . $squad->logo_path) : null,
            ];
        })->toArray();

        // Enviamos los datos a Vue
       return Inertia::render('Developer/Squads/Index', [
            'managedSquads' => $managedSquads,
            'memberSquads'  => $memberSquads
        ]);
    }

    // 2. Muestra el formulario de creación
   // 2. Muestra el formulario de creación
    public function create()
    {
        // Candado: ¿Ya lidera un equipo?
        if (\App\Models\Squad::where('leader_user_id', auth()->id())->exists()) {
            // Si ya tiene uno, lo devolvemos a la vista anterior con un error
            return redirect()->route('squads.index')
                             ->withErrors(['error' => 'Ya eres líder de un equipo. No puedes crear otro.']);
        }

        return Inertia::render('Developer/Squads/Create');
    }

    // 3. Guarda el equipo
    public function store(StoreSquadRequest $request)
    {
        // Candado doble (por si envían una petición directa)
        if (\App\Models\Squad::where('leader_user_id', auth()->id())->exists()) {
            return redirect()->route('squads.index')
                             ->withErrors(['error' => 'Operación no permitida.']);
        }

        // Creamos el equipo usando Eloquent...
        $squad = Squad::create([
            'leader_user_id' => $request->user()->id,
            'squad_name'     => $request->squad_name,
            'specialty'      => $request->specialty,
        ]);

        return redirect()->route('squads.edit', $squad->id)
                         ->with('success', 'Squad creado exitosamente.');
    }
   public function show(Squad $squad)
    {
        $members = $squad->members()
                         ->select('users.id', 'users.name', 'users.last_name', 'squad_user.created_at')
                         ->get();

        

        return Inertia::render('Marketplace/SquadProfile', [
            'squad'    => $squad->only('id', 'squad_name', 'specialty'), // Solo datos necesarios
            'members'  => $members,
            'logo_url' => $squad->logo_path ? asset('storage/squads/' . $squad->logo_path) : null,
        ]);
    }

    // Actualiza el logo del equipo
    public function updateLogo (UpdateSquadLogoRequest $request, Squad $squad){
        //Elimina el logo viejo
        if ($squad->logo_path) {
            Storage::disk('squads')->delete($squad->logo_path);
        }
        //Almacenamiento en disco
        $ruta = $request->file('logo')->store('/', 'squads');
        
        //Sincroniza con la bdd
        $squad->update(['logo_path' => $ruta]);
        
        return back()->with('success', __('messages.squads.logo_updated'));
    }
    //Muestra el Panel de Administración Privado (Solo para el Líder)
    public function edit(Request $request, Squad $squad)
    {
        $user = $request->user();

        // Verificar que solo el líder pueda acceder a la configuración de su equipo
        abort_if($squad->leader_user_id !== $user->id, 403, 'Acceso denegado. Solo el líder puede administrar este equipo.');

        // Obtener miembros activos 
        $members = $squad->members()
                         ->select('users.id', 'users.name', 'users.last_name', 'users.email', 'squad_user.created_at')
                         ->get();

        // Obtener invitaciones pendientes
        $pendingInvitations = SquadInvitation::where('squad_id', $squad->id)
                                ->where('status', 'pending')
                                ->get();

        // Retornamos a tu vista Vue original donde el líder gestiona todo
        return Inertia::render('Developer/Squads/Show', [ 
            'squad'              => $squad,
            'members'            => $members,
            'pendingInvitations' => $pendingInvitations,
            'logo_url'           => $squad->logo_path ? asset('storage/squads/' . $squad->logo_path) : null,
        ]);
    }
}