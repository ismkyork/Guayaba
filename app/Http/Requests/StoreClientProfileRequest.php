<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // El middleware 'role:client' ya nos protege
    }

    public function rules(): array
    {
        return [
            'client_type'  => ['required', 'in:individual,company'],
            // Exigimos el company_name 
            'company_name' => ['required_if:client_type,company', 'nullable', 'string', 'max:255'],
            'industry'     => ['nullable', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'client_type.required'     => 'Debes seleccionar si eres un individuo o una empresa.',
            'company_name.required_if' => 'El nombre de la empresa es obligatorio si seleccionas tipo "Empresa".',
        ];
    }
}