<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use Inertia\Inertia;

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
    public function clientDashboard()
    {
        return Inertia::render('Client/Dashboard');
    }

    public function clientProjects()
    {
        return Inertia::render('Client/Projects');
    }

    public function clientSupport()
    {
        return Inertia::render('Client/Support');
    }

    public function clientChat()
    {
        return Inertia::render('Client/Chat');
    }
}