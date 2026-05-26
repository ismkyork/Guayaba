<?php

namespace App\Http\Controllers;

use App\Models\Squad;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SquadController extends Controller
{
    // 1. Muestra la pantalla principal con los datos reales
    public function index()
    {
        $user = Auth::user();

        // Equipos que el usuario administra
        $managedSquads = Squad::where('leader_user_id', $user->id)->get()->map(function ($squad) {
            $membersCount = DB::table('squad_user')->where('squad_id', $squad->id)->count();
            $pendingRequests = DB::table('squad_invitations')
                                 ->where('squad_id', $squad->id)
                                 ->where('status', 'pending')
                                 ->count();

            return [
                'id' => $squad->id,
                'squad_name' => $squad->squad_name,
                'status' => 'Activo', 
                'members_count' => $membersCount + 1, // +1 para incluir al líder
                'max_members' => 5, 
                'pending_money' => '0.00', 
                'pending_requests' => $pendingRequests
            ];
        })->toArray(); // <-- El toArray() previene errores en Vue

        // Equipos a los que pertenece
        $memberSquadIds = DB::table('squad_user')->where('user_id', $user->id)->pluck('squad_id');
        
        $memberSquads = Squad::whereIn('id', $memberSquadIds)->get()->map(function ($squad) {
            $leader = DB::table('users')->where('id', $squad->leader_user_id)->first();

            return [
                'id' => $squad->id,
                'squad_name' => $squad->squad_name,
                'leader_name' => $leader ? $leader->name : 'Desconocido',
                'role' => 'Miembro', 
                'pending_tasks' => 0 
            ];
        })->toArray(); // <-- El toArray() previene errores en Vue

        // Enviamos los datos a Vue
        return Inertia::render('Squads/Index', [
            'managedSquads' => $managedSquads,
            'memberSquads' => $memberSquads
        ]);
    }

    // 2. Muestra el formulario de creación
    public function create()
    {
        return Inertia::render('Squads/Create');
    }

    // 3. Guarda el equipo en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'squad_name' => 'required|string|max:255|unique:squads,squad_name',
            'specialty'  => 'required|string|max:255',
        ]);

        $user = Auth::user();

        // Creamos el equipo. El usuario autenticado es el líder automáticamente.
        Squad::create([
            'leader_user_id'   => $user->id,
            'squad_name'       => $request->squad_name,
            'specialty'        => $request->specialty,
            'reputation_score' => 0,
        ]);

        // Redirigimos al index
        return redirect()->route('squads.index');
    }

    // Muestra el panel de administración de un equipo específico
    public function show($id)
    {
        $squad = Squad::findOrFail($id);
        $user = Auth::user();

        // Verificar que solo el líder pueda acceder a esta vista
        if ($squad->leader_user_id !== $user->id) {
            abort(403, 'Acceso denegado. Solo el líder puede administrar este equipo.');
        }

        // Obtener miembros activos (unión entre squad_user y users)
        $members = DB::table('squad_user')
            ->join('users', 'squad_user.user_id', '=', 'users.id')
            ->where('squad_user.squad_id', $squad->id)
            ->select('users.name', 'users.email', 'users.last_name', 'squad_user.created_at')
            ->get();

        // Obtener invitaciones pendientes
        $pendingInvitations = DB::table('squad_invitations')
            ->where('squad_id', $squad->id)
            ->where('status', 'pending')
            ->select('email', 'created_at')
            ->get();

        return Inertia::render('Squads/Show', [
            'squad' => $squad,
            'members' => $members,
            'pendingInvitations' => $pendingInvitations
        ]);
    }
}