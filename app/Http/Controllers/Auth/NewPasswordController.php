<?php

namespace App\Http\Controllers\Auth;

//Importaciones necesarias
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class NewPasswordController extends Controller
{
    /**
     * Vista de restablecimiento de contraseña.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('Auth/ResetPassword', [
            'email' => $request->email,
            'token' => $request->route('token'),
        ]);
    }

    /**
     * Procesa la solicitud de restablecimiento de contraseña y actualiza la credencial
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Válida que el token, el correo y la nueva contraseña cumplan con las reglas de seguridad
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            // La validación de la contraseña asume las reglas globales
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults(),
                function ($attribute, $value, $fail) use ($request){
                    $user = User::where('email', $request->email)->first();

                    // Si la nueva credencial es igual que la anterior lanza un error
                    if ($user && Hash::check($value, $user->password)){
                        $fail(__('passwords.same_password'));
                    }
                }
            ]
        ]);

        // Ejecuta el restablecimiento de la credencial y dispara el evento
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // Si se cumple con éxito redirige al login con mensaje de estado 
        if ($status == Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', __($status));
        }
        // de lo contrario manda un error de validación
        throw ValidationException::withMessages([
            'email' => [trans($status)],
        ]);
    }
}
