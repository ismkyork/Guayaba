<?php

namespace App\Http\Controllers\Auth;

// Importaciones necesarias
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Models\SquadInvitation;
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

    {   //Datos validados
        $data = $request->validated();
        
        $finalRoleId = $data['role_id']; 
        $invitation = null;

        //Si el formulario trae un token se procesa la invitación
        if (!empty($data['invitation_token'])) {
            
            $invitation = SquadInvitation::where('token', $data['invitation_token'])
                ->where('status', 'pending')
                ->first();
            //Si el token es falso o el correo no coincide
            if (!$invitation || $invitation->email !== $data['email']) {
                throw ValidationException::withMessages([
                    'email' => 'La invitación no es válida o el correo no coincide.',
                ]);
                
            }
            //Si es invitado a un squad queda fijo el rol de squad_member
            $finalRoleId = 3;
        }
        // Creación del usuario
        $user = User::create([
            'name' => $data['name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']), //Contraseña encriptada
            'role_id' => $finalRoleId, 
        ]);

        

        //Evento que hace que se envie el email
        event(new Registered($user));

        // Usuario recien registrado entra directamente
        Auth::login($user);

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
