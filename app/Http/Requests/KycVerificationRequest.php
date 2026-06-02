<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KycVerificationRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado a hacer esta petición.
     */
    public function authorize(): bool
    {
        // Retornamos true porque la seguridad principal (saber si está logueado) 
        // ya la está manejando el middleware 'auth' en tu archivo de rutas.
        return true; 
    }

    /**
     * Obtiene las reglas de validación que se aplicarán a la petición.
     */
   public function rules(): array
    {
        return [
            'birth_date'      => ['required', 'date'],
            'domicile'        => ['required', 'string', 'max:255'],
            'city'            => ['required', 'string', 'max:100'],
            'postal_code'     => ['nullable', 'string', 'max:20'],
            'document_type'   => ['required', 'string'],
            'document_number' => ['required', 'string', 'max:50'],
            'document_file'   => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'face_photo'      => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    /**
     * (Opcional pero recomendado) Personalizar los mensajes de error al español.
     */
    public function messages(): array
    {
        return [
            'document_file.required' => 'Debes subir un documento de identidad.',
            'document_file.mimes' => 'El documento debe ser un PDF o una imagen (JPG, PNG).',
            'document_file.max' => 'El documento no puede pesar más de 2MB.',
            'document_type.in' => 'El tipo de documento seleccionado no es válido.',
        ];
    }
}