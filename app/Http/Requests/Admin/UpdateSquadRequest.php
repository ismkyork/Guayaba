<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSquadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'squad_name'       => ['required', 'string', 'max:255', Rule::unique('squads', 'squad_name')->ignore($this->route('squad'))],
            'specialty'        => ['required', 'string', 'max:255'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'logo_path'        => ['nullable', 'string', 'max:255'],
            'reputation_score' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'leader_user_id'   => ['required', 'exists:users,id'],
            'members'          => ['nullable', 'array'],
            'members.*'        => ['exists:users,id'],
        ];
    }
}
