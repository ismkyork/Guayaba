<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DestroySquadMemberRequest extends FormRequest
{
    
     // Determina si el usuario está autorizado para hacer esta petición.
     
    public function authorize(): bool
    {
        // Capturamos el escuadrón y el usuario a expulsar desde la URL
        $squad = $this->route('squad'); 
        $userToKick = $this->route('user');

        // 1. Verificamos si quien intenta expulsar es el líder
        if ($squad->leader_user_id !== auth()->id()) {
            return false; // Retorna false y Laravel lanza un error 403 automáticamente
        }

        // 2. Seguridad extra: Evitamos que el líder se expulse a sí mismo
        if ($squad->leader_user_id === $userToKick->id) {
            abort(422, 'No puedes expulsarte a ti mismo del escuadrón.');
        }

        return true; // Todo en orden, puede proceder
    }

    
     //Obtiene las reglas de validación que se aplican a la petición.
     
    public function rules(): array
    {
        // Queda vacío porque la acción de borrar se hace mediante un botón, sin enviar datos de texto
        return [];
    }
}