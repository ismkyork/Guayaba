<?php

namespace App\Http\Requests;

use App\Models\ProjectMatch;
use Illuminate\Foundation\Http\FormRequest;

class StartNegotiationRequest extends FormRequest
{
    /**
     * Determina si el usuario tiene permiso para iniciar esta negociación.
     */
    public function authorize(): bool
    {
        $match = $this->route('match');
        $user = $this->user();

        if (!$match || !$user) {
            return false;
        }
        
        // Verifica si el usuario autenticado es el dueño de este proyecto
        $isClient = $match->project->client_id === ($user->clientProfile->id ?? null);

        //Verifica si es el líder del squad
        $isSquadLeader = $match->squad->leader_user_id === $user->id;

        if ($isClient) {
            $this->merge(['validated_role' => 'client']);
            return true;
        }

        if ($isSquadLeader) {
            $this->merge(['validated_role' => 'squad']);
            return true;
        }
        // Si no es ninguno se le niega el acceso
        return false;
    }

    /**
     * Reglas de validación.
     */
    public function rules(): array
    {
        return [
        ];
    }
}
