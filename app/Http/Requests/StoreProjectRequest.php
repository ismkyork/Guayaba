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
            'budget_range' => 'nullable|string|max:100',
            // Usamos los enum exactos de tu migración
            'status' => 'nullable|in:open,matched,in_progress,completed' 
        ];
    }
}