<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSquadLogoRequest extends FormRequest
{
    /**
     * Usuario autorizado para realizar la petición
     */
    public function authorize(): bool
    {
        //Se recupera el modelo por la ruta
        $squad = $this->route('squad');
        
        // Solo lo puede hacer el líder
        return $squad && $squad->leader_user_id === $this->user()->id;
    }

    /**
     * Reglas de validación
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'logo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }
}
