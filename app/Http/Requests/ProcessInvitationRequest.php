<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProcessInvitationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // El modelo ProjectMatch ya viene inyectado automáticamente por la ruta
        $match = $this->route('match');
        
        // Cargamos la relación si no está en memoria para evitar consultas perezosas
        $match->loadMissing('squad');

        // Solo el líder del squad invitado tiene permitido procesar esta acción
        return $match->squad->leader_user_id === $this->user()->id;
    }

    public function rules(): array
    {
        // No hay campos que validar en el cuerpo de la petición
        return [];
    }
}
