<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Squad;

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

    // Asegúrate de tener: use Illuminate\Support\Facades\DB; al inicio del archivo

    public function adminProjects()
    {
        // 1. Buscamos TODOS los proyectos y cruzamos con clientes, y con el squad asignado (si lo tiene)
        $proyectosRaw = \Illuminate\Support\Facades\DB::table('projects')
            ->join('users', 'projects.client_id', '=', 'users.id')
            ->leftJoin('clients', 'users.id', '=', 'clients.user_id')
            // Hacemos join con los matches para saber qué equipo lo está trabajando
            ->leftJoin('project_matches', function($join) {
                $join->on('projects.id', '=', 'project_matches.project_id')
                     ->where('project_matches.status', '=', 'accepted');
            })
            // Hacemos join con los squads para sacar el nombre del equipo
            ->leftJoin('squads', 'project_matches.squad_id', '=', 'squads.id')
            ->select(
                'projects.id',
                'projects.title',
                'projects.budget_range',
                'projects.status as db_status',
                'users.name as client_name',
                'users.last_name as client_lastname',
                'clients.company_name',
                'squads.squad_name'
            )
            ->orderBy('projects.id', 'desc')
            ->get();

        // 2. Mapeamos los datos para que el diseño no se rompa y traduzca los estados
        $allProjects = $proyectosRaw->map(function ($proyecto) {
            
            // Traducimos el estado de la BDD ('open', 'in_progress'...) a las etiquetas que usa tu UI
            $estadosUI = [
                'open' => 'PENDIENTE',
                'matched' => 'ASIGNADO',
                'in_progress' => 'EN PROGRESO',
                'completed' => 'COMPLETADO'
            ];

            // Simulamos el progreso según el estado
            $progreso = 0;
            if ($proyecto->db_status === 'completed') $progreso = 100;
            if ($proyecto->db_status === 'in_progress') $progreso = rand(30, 80);

            return [
                'id' => $proyecto->id,
                'name' => strtoupper($proyecto->title),
                // Si no tiene nombre de empresa, ponemos el nombre personal del cliente
                'client' => $proyecto->company_name ?? ($proyecto->client_name . ' ' . $proyecto->client_lastname),
                'budget' => $proyecto->budget_range ?? 'N/A',
                'status' => $estadosUI[$proyecto->db_status] ?? 'DESCONOCIDO',
                'progress' => $progreso,
                'team' => $proyecto->squad_name ?? 'Sin asignar',
                'deadline' => '2026-12-31', // TODO: Conectar con la fecha de hitos
                'members' => rand(3, 7), // Dato simulado temporal
                // Prioridad aleatoria para darle color a la tabla
                'priority' => fake()->randomElement(['ALTA', 'MEDIA', 'BAJA', 'CRITICA']) 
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
     * Elimina un usuario
     */
    public function destroyUser(User $user)
    {
        // Medida de seguridad: El admin no puede borrarse a sí mismo
        if (auth()->id() === $user->id) {
            return back()->withErrors(['error' => 'No puedes eliminar tu propia cuenta.']);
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
            'reputation_score' => 'nullable|numeric|min:0|max:5',
            'leader_user_id' => 'required|exists:users,id',
            'members' => 'nullable|array',
            'members.*' => 'exists:users,id',
        ]);

        $squad = Squad::create([
            'squad_name' => $validated['squad_name'],
            'specialty' => $validated['specialty'],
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
            'reputation_score' => 'nullable|numeric|min:0|max:5',
            'leader_user_id' => 'required|exists:users,id',
            'members' => 'nullable|array',
            'members.*' => 'exists:users,id',
        ]);

        $squad->update([
            'squad_name' => $validated['squad_name'],
            'specialty' => $validated['specialty'],
            'reputation_score' => $validated['reputation_score'] ?? 0,
            'leader_user_id' => $validated['leader_user_id'],
        ]);

        // Sincronizar miembros (relación many-to-many)
        $squad->members()->sync($validated['members'] ?? []);

        return back();
    }

    /**
     * ADMIN Eliminar un squad
     */
    public function destroySquad(Squad $squad)
    {
        // Opcional: desvincular miembros antes de eliminar
        $squad->members()->detach();
        $squad->delete();

        return back();
    }

//---------------------------------------------DEV--------------------------------------------------
    public function devProjects()
    {
        // Esto le dice a Inertia que busque el archivo resources/js/Pages/Developer/Projects.vue
        return \Inertia\Inertia::render('Developer/Projects');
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
        // 1. Buscamos solo los proyectos que estén 'open' (disponibles para postularse)
        // y traemos los datos del cliente y su empresa.
        $proyectosRaw = \Illuminate\Support\Facades\DB::table('projects')
            ->join('users', 'projects.client_id', '=', 'users.id')
            ->join('clients', 'users.id', '=', 'clients.user_id')
            ->where('projects.status', 'open')
            ->select(
                'projects.id as project_id',
                'projects.title',
                'projects.general_objective',
                'projects.budget_range',
                'users.name',
                'users.last_name',
                'clients.company_name',
                'clients.industry'
            )
            ->orderBy('projects.created_at', 'desc')
            ->get();

        // 2. Mapeamos la data exactamente a las variables que espera tu ClientCard
        $clientsToVue = $proyectosRaw->map(function ($proyecto) {
            return [
                'id' => $proyecto->project_id,
                'company' => $proyecto->company_name ?? 'Cliente Independiente',
                'clientName' => $proyecto->name . ' ' . $proyecto->last_name,
                'industry' => $proyecto->industry ?? 'Tecnología',
                'reputation' => rand(3, 5), // TODO: Calcular con los reviews reales a futuro
                'budget' => $proyecto->budget_range ?? 'A convenir',
                // Combinamos el título del proyecto y el objetivo para la descripción
                'description' => 'PROYECTO: ' . $proyecto->title . ' - ' . $proyecto->general_objective,
                'activeProjects' => rand(1, 3), // Dato temporal para el diseño
                'totalProjects' => rand(2, 10)  // Dato temporal para el diseño
            ];
        });

        // 3. Enviamos la data a la vista
        return Inertia::render('Developer/MarketPlace', [
            'clients' => $clientsToVue
        ]);
    }

    public function devDashboard()
    {
        $user = auth()->user();
        
        // Buscamos si el usuario es LÍDER de algún squad
        $managedSquad = \App\Models\Squad::where('leader_user_id', $user->id)->first();

        // Le pasamos el ID del squad que lidera (o null si no lidera ninguno)
        return Inertia::render('Developer/Dashboard', [
            'managedSquadId' => $managedSquad ? $managedSquad->id : null
        ]);
    }

//---------------------------------------CLIENT--------------------------------------------------------
    public function clientDashboard()
    {
        return Inertia::render('Client/Dashboard');
    }

    public function clientProjects()
    {
        return Inertia::render('Client/Projects');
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
    public function clientMarketplace()
    {
        // 1. Buscamos todos los squads en la BDD con su líder y contamos sus miembros
        $squadsRaw = Squad::with(['leader'])->withCount('members')->get();

        // 2. Mapeamos la data para que el Frontend la lea perfectamente
        $squads = $squadsRaw->map(function ($squad) {
            return [
                'id' => $squad->id,
                'name' => $squad->squad_name,
                'leader' => $squad->leader ? $squad->leader->name . ' ' . $squad->leader->last_name : 'Sin Líder',
                'specialty' => $squad->specialty,
                'reputation' => (int) $squad->reputation_score,
                'members' => $squad->members_count, 
                'projectsCompleted' => rand(2, 15), // Dato temporal para diseño
                'description' => 'Equipo especializado en ' . $squad->specialty . ' listos para tu proyecto.',
                'image' => null
            ];
        });

        // 3. Retornamos la vista pasándole los datos
        return Inertia::render('Client/MarketPlace', [
            'squads' => $squads
        ]);
    }

}