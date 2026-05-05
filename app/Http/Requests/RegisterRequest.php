<?php

namespace App\Http\Requests;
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
        ];
    }

    // Mensajes de Error personalizados
    #[Override] //Sobreescribe el método 
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio',
            'last_name.required' => 'El apellido es obligatorio',
            'email.required' => 'El correo electrónico es obligatorio',
            'email.email' => 'El correo electrónico es inválido',
            'email.unique' => 'El correo electrónico ya está registrado',
            'password.required' => 'La contraseña es obligatoria',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres',
            'password.confirmed' => 'Las contraseñas no coinciden',
            'password.mixed' => 'La contraseña debe contener mínimo una letra mayúscula y una minúscula',
            'password.numbers' => 'La contraseña debe contener por lo menos un número',
            'password.symbols' => 'La contraseña debe tener por lo menos un simbolo (ej. %, @, $, !)',
        ];
    }
}
