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

        // 1. Guardar el archivo físicamente en el servidor
        $rutaArchivo = null;
        if ($request->hasFile('document_file')) {
            $archivo = $request->file('document_file');
            $rutaArchivo = $archivo->store('kyc_documents', 'local'); 
        }

        // 2. Guardar los datos en la NUEVA tabla kyc_profiles (Inserción)
        // 2. Guardar los datos en la NUEVA tabla kyc_profiles (Inserción)
        KycProfile::create([
            'user_id'             => $user->id,
            'birth_date'          => $request->birth_date,
            'domicile'            => $request->domicile,
            'city'                => $request->city,
            'postal_code'         => $request->postal_code,
            'document_type'       => $request->document_type,
            'document_number'     => $request->document_number,
            'document_photo_path' => $rutaArchivo,
        ]);
    

        // 3. Actualizar el estado del usuario (Actualización)
        $user->kyc_verified = true;
        $user->save();

        // 4. Redirigir al usuario al Dashboard
        return redirect()->route('dashboard')->with('success', '¡Identidad verificada con éxito!');
    }
}