<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ApproveNegotiationStepRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $match = $this->route('match');
        $user = $this->user();

        // Si no hay match o el usuario no está autenticado, bloqueamos de inmediato.
        if (!$match || !$user) {
            return false;
        }
        // Se verifica si el usuario en sesión es el cliente dueño del proyecto
        $isClient = $match->project->client_id === ($user->clientProfile->id ?? null);

        // Se veriifica si el usuario en sesión es el líder del escuadrón asociado al match
        $isSquadLeader = $match->squad->leader_user_id === $user->id;

        // Verifica que sean ambos
        if ($isClient) {
            $this->merge(['validated_role' => 'client']);
            return true;
        }

        if ($isSquadLeader) {
            $this->merge(['validated_role' => 'squad']);
            return true;
        }

        // Si el usuario no es ni el cliente dueño ni el líder del squad, se le deniega el acceso (403).
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
