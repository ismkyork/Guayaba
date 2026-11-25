<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Models\Client; // <--- 1. IMPORTACIÓN OBLIGATORIA
use App\Models\SquadInvitation;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

 public function store(RegisterRequest $request): RedirectResponse
    {   
        $data = $request->validated();
        $finalRoleId = (int) $data['role_id']; 
        $invitation = null;

        if (!empty($data['invitation_token'])) {
            $invitation = SquadInvitation::where('token', $data['invitation_token'])->where('status', 'pending')->first();
            if (!$invitation || $invitation->email !== $data['email']) {
                throw ValidationException::withMessages(['email' => 'La invitación ha caducado o el correo no coincide.']);
            }
            
            session(['pending_invitation_token' => $data['invitation_token']]);
            $finalRoleId = 3;
        }

        // =========================================================
        // TRANSACCIÓN ATÓMICA: Si Client::create falla, User::create se deshace solo.
        // =========================================================
        $user = DB::transaction(function () use ($data, $finalRoleId, $request) {
            //Crear el usuario
            $newUser = User::create([
                'name'      => $data['name'],
                'last_name' => $data['last_name'],
                'email'     => $data['email'],
                'password'  => Hash::make($data['password']),
                'role_id'   => $finalRoleId, 
            ]);

            if ($finalRoleId === 2) {
                $client = Client::create([
                    'user_id'      => $newUser->id,
                    'company_name' => $request->input('company_name', $data['name'] . ' Company'),
                    'client_type'  => $request->input('client_type', 'company'), // Seguro por defecto
                    'industry'     => $request->input('industry', 'Tecnología'),
                    'description'  => $request->input('description'),
                ]);

                $client->wallet()->create([
                    'balance_available' => 0,
                    'balance_held'      => 0,
                ]);
            }

            return $newUser;
        });

        // Si la transacción arrojó un return exitoso, despachamos el login:
        event(new Registered($user));
        Auth::login($user);

        return redirect()->intended(route('dashboard', absolute: false));
    }
}