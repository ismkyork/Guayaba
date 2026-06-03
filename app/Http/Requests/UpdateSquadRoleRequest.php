<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSquadRoleRequest extends FormRequest
{
    
     //Determina si el usuario está autorizado para hacer esta petición.
     
    public function authorize(): bool
    {
        // Capturamos el escuadrón directamente de la URL
        $squad = $this->route('squad'); 

        // Solo permitimos el paso si el usuario autenticado es el líder del escuadrón
        return $squad->leader_user_id === auth()->id();
    }

    
     //Obtiene las reglas de validación que se aplican a la petición.
     
    public function rules(): array
    {
        return [
            'role' => 'required|string|max:50'
        ];
    }

    
     // Mensajes de error personalizados en español
     
    public function messages(): array
    {
        return [
            'role.required' => 'Debes especificar un rol para el miembro.',
            'role.max' => 'El nombre del rol no puede tener más de 50 caracteres.'
        ];
    }
}