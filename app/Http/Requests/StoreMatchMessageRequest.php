<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMatchMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $match = $this->route('match');
        $user = $this->user();

        if (!$match || !$user) {
            return false;
        }

        $match->loadMissing(['project', 'squad']);

        $isClient = $match->project && $match->project->user_id === $user->id;
        $isDeveloper = $match->squad && $match->squad->user_id === $user->id;

        return $isClient || $isDeveloper;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'text' => ['required', 'string'],
        ];
    }
}
