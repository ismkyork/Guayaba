<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChatbotMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'message' => 'required|string|min:1',
            'history' => 'nullable|array',
            'history.*.role' => 'required|in:user,model,system',
            'history.*.text' => 'required|string',
        ];
    }
}
