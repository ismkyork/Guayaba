<?php

namespace App\Http\Requests;

use App\Models\Squad;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSquadRequest extends FormRequest
{
    /**
     * Solo el líder del escuadrón puede actualizar su información.
     */
    public function authorize(): bool
    {
        /** @var Squad|null $squad */
        $squad = $this->route('squad');

        return $squad !== null && $this->user()?->id === $squad->leader_user_id;
    }

    /**
     * Reglas de validación para la actualización del escuadrón.
     */
    public function rules(): array
    {
        return [
            'squad_name'  => ['sometimes', 'required', 'string', 'max:255'],
            'specialty'   => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
