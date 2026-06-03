<?php

namespace App\Http\Controllers;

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
    public function adminDashboard()
    {
        return Inertia::render('Admin/Dashboard');
    }

    public function devDashboard()
    {
        // Se renderiza el Dashboard original sin romper el frontendd
        return Inertia::render('Developer/Dashboard');
    }

    public function clientDashboard()
    {
        return Inertia::render('Client/Dashboard');
    }
}