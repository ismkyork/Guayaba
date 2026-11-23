<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Redirige al usuario autenticado hacia el panel correspondiente a su rol.
     */
    public function index(Request $request): RedirectResponse
    {
        $role = $request->user()->role?->name;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'squad_member') {
            return redirect()->route('dev.dashboard');
        }

        if ($role === 'client') {
            return redirect()->route('client.dashboard');
        }

        abort(403, __('messages.auth.no_role'));
    }
}