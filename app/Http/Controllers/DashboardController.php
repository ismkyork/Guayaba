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

    public function adminProjects()
    {
        return Inertia::render('Admin/Projects');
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
        return Inertia::render('Developer/MarketPlace');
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
        return Inertia::render('Client/MarketPlace');
    }

}