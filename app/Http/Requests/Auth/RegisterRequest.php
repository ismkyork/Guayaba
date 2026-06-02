<?php

namespace App\Http\Requests\Auth;
// Importaciones necesarias
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Override;

// Maneja la validación del formulario de registro
class RegisterRequest extends FormRequest
{
    /**
     * Indica que todos pueden registrarse
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            //Reglas de seguridad, las hereda del archivo global del sistema
            'password' => ['required','confirmed', \Illuminate\Validation\Rules\Password::defaults()],
            // Solo permite registro de clientes o miembros de squad
            'role_id' => ['required', 'integer', 'in:2,3'], 
            'invitation_token' => ['nullable', 'string'],
        ];
    }

    
}
