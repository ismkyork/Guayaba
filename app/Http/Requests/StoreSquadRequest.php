<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Auth\Access\AuthorizationException;

class StoreSquadRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Solo miramos tu nuevo campo binario:
        return (bool) $this->user()->kyc_verified;
    }

    protected function failedAuthorization()
    {
        throw new AuthorizationException('Acceso denegado: Debes ser un Programador y tener tu identidad (KYC) verificada para poder crear un equipo.');
    }

    public function rules(): array
    {
        return [
            'squad_name' => ['required', 'string', 'max:255', 'unique:squads,squad_name'],
            'specialty'  => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'logo_path' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'squad_name.required' => 'El nombre del equipo es obligatorio.',
            'squad_name.unique'   => 'Este nombre de equipo ya está en uso. ¡Elige otro!',
            'specialty.required'  => 'Debes especificar la especialidad del equipo.',
        ];
    }
}