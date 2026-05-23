<?php

namespace App\Http\Controllers;

use App\Models\Squad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\SquadInvitationMail;


class SquadMemberController extends Controller
{
    // Registro y generación de invitaciones

    public function store (Request $request){
        
        // Pedir id del equipo y correo eléctronico
        $request->validate([
            'squad_id' => ['required', 'integer', 'exists:squads,id'],
            'email' => ['required', 'email'],
        ]);

        //Buscar al equipo en la bdd
        $squad = Squad::findOrFail($request->squad_id);

        //Verificar que el líder los este registrando
        if ($squad->leader_user_id !== Auth::id()){
            abort(403, 'Solo el líder puede invitar miembros');
        }

        //El líder no puede ser parte del squad
        if (Auth::user()->email === $request->email){
            return back()->withErrors(['email' => 'No puedes invitarte a ti mismo']);
        }

        // Añadir al usuario sin duplicar registros
        $invitation = DB::table('squad_invitations')
            ->where('squad_id', $squad->id)
            ->where('email', $request->email)
            ->where('status', 'pending')
            ->first();
        if($invitation){
            return back()->withErrors(['email', 'Ya existe una invitación pendiente']);
        }

        //Token único
        $token = Str::random(32);

        //Agregar los datos a la tabla
        DB::table('squad_invitations')->insert([
            'squad_id' => $squad->id,
            'email' => $request->email,
            'token' => $token,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        //Enviar el correo al usuario
        Mail::to($request->email)->send(new SquadInvitationMail($squad, $token));

        // Retorna a la vista anterior con mensaje de éxito
        return back()->with('success', 'Te has unido al equipo exitosamente.');


    }
}
