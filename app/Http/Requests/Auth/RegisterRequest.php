<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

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
            'name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            
            'email' => [
                'required',
                'string',
                'lowercase',
                'max:254',
                // Regex estricta: 6-30 caracteres (letras, nums, puntos) + @ + dominio
                'regex:/^[a-zA-Z0-9.]{6,30}@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'unique:users,email'
            ],
            
            'password' => ['required', 'confirmed', Password::defaults()],
            'role_id' => ['required', 'integer', 'in:2,3'], 
            'invitation_token' => ['nullable', 'string'],

            // =========================================================
            // NUEVOS: Permisos  para la tabla 'clients'
            // =========================================================
           'company_name' => ['nullable', 'string', 'max:100'],
            'client_type'  => ['nullable', 'string', 'in:company,individual'], 
            'industry'     => ['nullable', 'string', 'max:80'],
            'description'  => ['nullable', 'string', 'max:1000'],
        ];
    }
}