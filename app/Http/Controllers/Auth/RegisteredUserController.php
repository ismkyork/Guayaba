<?php

namespace App\Http\Controllers\Auth;

// Importaciones necesarias
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

// Maneja el flujo de registro de usuarios
class RegisteredUserController extends Controller
{
    /**
     * Muestra el formulario de registro
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Procesa el formulario de registro
     *
     * @throws ValidationException
     */
    // Cambio de parámetro original por clase personalizada RegisterRequest
    public function store(RegisterRequest $request): RedirectResponse

    {   //Array con los datos validados
        $data = $request->validated();
        
        // Creación del usuario
        $user = User::create([
            'name' => $data['name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']), //Contraseña encriptada
            'role_id' => $data['role_id'], 
        ]);

        //Si el formulario trae un token se procesa la invitación
        if (!empty($data['invitation_token'])) {
            
            $invitation = DB::table('squad_invitations')
                ->where('token', $data['invitation_token'])
                ->where('status', 'pending')
                ->first();

            if ($invitation) {
                // Se agrega al equipo
                DB::table('squad_user')->insert([
                    'squad_id'   => $invitation->squad_id,
                    'user_id'    => $user->id,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                // Cambia el status a "aceptado"
                DB::table('squad_invitations')
                    ->where('id', $invitation->id)
                    ->update(['status' => 'accepted']);
            }
        }

        //Evento que hace que se envie el email
        event(new Registered($user));

        // Usuario recien registrado entra directamente
        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
