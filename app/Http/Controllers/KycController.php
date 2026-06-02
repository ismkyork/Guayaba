<?php

namespace App\Http\Controllers;

use App\Models\KycProfile; // 1. IMPORTAMOS EL NUEVO MODELO
use Illuminate\Http\Request;
use App\Http\Requests\KycVerificationRequest;
use Illuminate\Support\Facades\Storage;

class KycController extends Controller
{
    public function store(KycVerificationRequest $request)
    {
        $user = $request->user();
        // Datos validados
        $data = $request->validated();

        // 1. Guardar la Cédula físicamente
        $rutaArchivo = null;
        if ($request->hasFile('document_file')) {
            $archivo = $request->file('document_file');
            $rutaArchivo = $archivo->store('kyc_documents', 'local');
        }

        // --- NUEVO: Guardar la Selfie físicamente ---
        $rutaRostro = null;
        if ($request->hasFile('face_photo')) {
            $rostro = $request->file('face_photo');
            $rutaRostro = $rostro->store('kyc_faces', 'local');
        }
        // ---------------------------------------------

        // 2. Guardar los datos en la tabla kyc_profiles
        KycProfile::create([
            'user_id'             => $user->id,
            'birth_date'          => $data->birth_date,
            'domicile'            => $data->domicile,
            'city'                => $data->city,
            'postal_code'         => $data->postal_code,
            'document_type'       => $data->document_type,
            'document_number'     => $data->document_number,
            'document_photo_path' => $rutaArchivo,
            'face_photo_path'     => $rutaRostro, // <-- NUEVO: Enviar la ruta a la BD
        ]);

        // 3. Actualizar el estado del usuario
        $user->kyc_status = 'pending'; // Recuerda usar la columna correcta aquí
        $user->save();

        // 4. Redirigir (Inertia lo maneja automáticamente)
        return back();
    }
}

