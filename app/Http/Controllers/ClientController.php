<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Http\Requests\StoreClientProfileRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClientController extends Controller
{

     // Muestra el formulario para que el cliente llene o edite sus datos.
    
    public function edit(Request $request)
    {
        $user = $request->user();
        // Cargamos el perfil actual si existe 
        $clientProfile = $user->clientProfile;

        return Inertia::render('Client/Profile', [
            'profile' => $clientProfile
        ]);
    }

    
     //Guarda o actualiza la informacion del perfil del cliente.
     
    public function store(StoreClientProfileRequest $request)
    {
        $user = $request->user();

        // updateOrCreate busca el primer array, si lo encuentra actualiza con el segundo.
        // Si no lo encuentra, crea un registro nuevo fusionando ambos arrays.
        Client::updateOrCreate(
            ['user_id' => $user->id], // para buscar
            [
                'client_type'  => $request->client_type,
                // Si es individuo, forzamos a nulo el nombre de la empresa por seguridad
                'company_name' => $request->client_type === 'individual' ? null : $request->company_name,
                'industry'     => $request->industry,
                'description'  => $request->description,
            ]
        );

        return redirect()->route('client.dashboard')->with('success', 'Perfil actualizado correctamente.');
    }
}