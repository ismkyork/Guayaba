<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'general_objective' => 'required|string', 
            'detailed_requirements' => 'nullable|string', 
            'complexity_score' => 'nullable|integer|min:1|max:100',
            'budget_range' => 'nullable|string|max:100',
            'status' => 'nullable|in:draft,open,matched,in_progress,completed',
            'suggested_skills' => 'nullable|array',
            'suggested_skills.*' => 'string'
        ];
    }
}