<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Auth\Access\AuthorizationException; // Importante para el mensaje de error

class StoreSquadRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado a hacer esta petición.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        // 1. Restricción KYC: Verificamos el estado en el ENUM de la tabla users
        $hasKycVerified = $user->kyc_status === 'verified';

        // 2. Restricción de Rol: Usamos la relación definida en tu modelo User.php
        // Validamos que la relación exista y que el nombre sea 'squad_member'
        $isSquadMember = $user->role && $user->role->name === 'squad_member';

        // Si ambas son verdaderas, el usuario puede pasar.
        return $hasKycVerified && $isSquadMember;
    }

    /**
     * (Opcional pero muy Pro) Personalizamos el error si la autorización falla.
     */
    protected function failedAuthorization()
    {
        throw new AuthorizationException('Acceso denegado: Debes ser un Programador y tener tu identidad (KYC) verificada para poder crear un equipo.');
    }

    /**
     * Reglas de validación de los datos del formulario.
     */
    public function rules(): array
    {
        return [
            'squad_name' => ['required', 'string', 'max:255', 'unique:squads,squad_name'],
            'specialty'  => ['required', 'string', 'max:255'],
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