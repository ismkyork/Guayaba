<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Squad;
use App\Models\SquadInvitation;
use Illuminate\Support\Facades\Auth;

class StoreSquadInvitationRequest extends FormRequest
{
    /**
     * Verifica si el usuario es líder del equipo
     */
    public function authorize(): bool
    {
        $squad = Squad::find($this->squad_id);


    // Si el equipo existe y el usario es el líder, continua
        return $squad && $squad->leader_user_id === Auth::id();
    }

    /**
     * Reglas de validación
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            // Pedir id del equipo y correo electrónico
            'squad_id' => ['required', 'integer', 'exists:squads,id'],
            'email' => [
                'required',
                'email',
                function ($attribute, $value, $fail){
                    //Esto evita que el líder se invite a si mismo
                    if( Auth::user()->email === $value){
                        $fail(__('messages.no_self_invite'));
                    }

                    // Evita duplicaciones al enviar las invitaciones
                    $exists = SquadInvitation::where('squad_id', $this->squad_id)
                        ->where('email', $value)
                        ->where('status', 'pending')
                        ->exists();
                    
                    if ($exists){
                        $fail(__('messages.duplicate_invite'));
                    }
                }
            ],
        ];
    }
}
