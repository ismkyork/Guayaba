<?php

namespace App\Http\Requests;

use App\Models\ProjectMatch;
use Illuminate\Foundation\Http\FormRequest;

class StoreMatchMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var ProjectMatch|null $match */
        $match = $this->route('match');
        $user = $this->user();

        return $match && $user && $match->isParticipant($user);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'text' => ['required', 'string', 'max:2000'],
        ];
    }
}
