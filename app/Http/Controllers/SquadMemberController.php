<?php

namespace App\Http\Controllers;

use App\Models\Squad;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\SquadInvitationMail;
use App\Models\SquadInvitation;
use App\Http\Requests\StoreSquadInvitationRequest;
use App\Http\Requests\DestroySquadMemberRequest;
use App\Http\Requests\UpdateSquadRoleRequest;

class SquadMemberController extends Controller
{
    
    // 1. Registro y generación de invitaciones (Envío de correo)
  
    public function store(StoreSquadInvitationRequest $request)
    {
        $data = $request->validated();

        // Token para identificar y validar la invitación
        $token = Str::random(32);

        $squad = Squad::find($data['squad_id']);
      

        // Guarda la invitación en estado pendiente 
        SquadInvitation::create([
            'squad_id' => $data['squad_id'],
            'email' => $data['email'],
            'token' => $token,
            'status' => 'pending',
        ]);

        // Enviar el correo al usuario
        Mail::to($request->email)->send(new SquadInvitationMail($squad, $token));

        $invitedUser = User::where('email', $data['email'])->first();
        if($invitedUser){
            $invitedUser->notify(new \App\Notifications\SquadInvitationNotification($squad, $request->user()));
        }

        // Retorna a la vista anterior con mensaje de éxito (Actualizado)
        return back()->with('success', __('messages.squads.invitation_sent'));
    }

    //Verifica la validez de una invitación antes de permitir su aceptación
    public function check(string $token)
    {
        //Busca la invitación pendiente asociada al token
        $invitation = SquadInvitation::where('token', $token)
            ->where('status', 'pending')
            ->first();

        //Si la invitación no existe o ya fue utilizada te manda al login
        if (!$invitation) {
            return redirect()->route('login')->withErrors(['error' => __('messages.squads.invitation_invalid')]);
        }

        //Si el usuario ya inicio sesión
        if (Auth::check()) {
            // Permite continuar si el correo es igual que el destinatario de la invitación
            if (Auth::user()->email === $invitation->email) {
                // Un usuario autenticado continua con la aceptación
                return redirect()->route('squads.invitation.accept', $token);
            } else {
                // Impide que otra cuenta utilice una invitación que no le corresponde
                return redirect()->route('dashboard')->withErrors(['error' => __('messages.squads.wrong_account')]);
            }
        }

        // Guarda la url de destino y se redirige al usuario después de iniciar sesión o registrarse
        session()->put('url.intended', route('squads.invitation.accept', $token));
        session()->put('guayaba_pending_invitation', route('squads.invitation.accept', $token));

        // Revisamos si el usuario ya está registrado en Guayaba
        $userExists = User::where('email', $invitation->email)->exists();

        // Si el usuario está registrado
        if ($userExists) {
            // Lo lleva al login
            return redirect()->route('login', [
                'email' => $invitation->email
            ]);
        } else {
            // En caso contrario lo lleva al registro
            return redirect()->route('register', [
                'email' => $invitation->email,
                'role' => 'squad_member',
                'invitation_token' => $token
            ]);
        }
    }


    
  
    // Validación de token y unión al equipo (Recepción)
    public function accept(string $token)
    {
        //Busca la invitación pendiente
        $invitation = SquadInvitation::where('token', $token)
            ->where('status', 'pending')
            ->first();

        if (!$invitation) {
            return redirect()->route('squads.index')->withErrors(['error' => __('messages.squads.invitation_invalid')]);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        //El correo autenticado debe coincidir con el invitado
        if ($user->email !== $invitation->email) {
            return redirect()->route('squads.index')->withErrors(['error' => __('messages.squads.login_required')]);
        }
        // Validación KYC
        // Verificamos si el usuario ya pasó por Didit 
        if ($user->kyc_status !== 'verified') {
            
            // Variable de sesión para que el sistema recuerde a dónde iba
            session()->put('url.intended', route('squads.invitation.accept', $token));
            session()->put('guayaba_pending_invitation', route('squads.invitation.accept', $token));

            // Ruta de verificación
            return redirect()->route('kyc.verify')
                ->withErrors(['error' => 'Debes completar y aprobar tu verificación de identidad (KYC) antes de unirte al escuadrón.']);
        }

        //Agrega el squad al usuario
        $user->squads()->syncWithoutDetaching([$invitation->squad_id]);

        //Marca la invitación como utilizada
        $invitation->update(['status' => 'accepted']);

        return redirect()->route('squads.index')->with('success', __('messages.squads.welcome'));
    }

   // Eliminar (Expulsar) a un miembro del escuadrón
    public function destroy(Squad $squad, User $user)
    {
        // Solo el líder puede expulsar
        if ($squad->leader_user_id !== auth()->id()) {
            abort(403, 'Acceso denegado: Solo el líder puede expulsar miembros.');
        }

        // Evitar que el líder se expulse a sí mismo
        if ($squad->leader_user_id === $user->id) {
            return back()->withErrors(['error' => 'No puedes expulsarte a ti mismo del escuadrón.']);
        }

        // ¡AQUÍ ESTABA EL ERROR! Usamos la relación correcta: members()
        $squad->members()->detach($user->id);

        return back()->with('success', 'El miembro ha sido expulsado del escuadrón.');
    }
    
    // Actualizar el rol interno de un miembro
    public function update(Request $request, Squad $squad, User $user)
    {
        //  Solo el líder puede cambiar roles
        if ($squad->leader_user_id !== auth()->id()) {
            abort(403, 'Acceso denegado: Solo el líder puede modificar roles.');
        }

        $request->validate([
            'role' => 'required|string|max:50'
        ]);

        // Actualizar la columna en la tabla pivote
        $squad->users()->updateExistingPivot($user->id, [
            'role' => $request->role
        ]);

        return back()->with('success', 'Rol del miembro actualizado correctamente.');
    }
    // Rechazar Invitación
    public function reject(Squad $squad){
        $user = Auth::user();
        $invitation = SquadInvitation::where('squad_id', $squad->id)
            ->where('email', $user->email)
            ->where('status', 'pending')
            ->first();

        if (!$invitation) {
            // mensaje fállido si la invitación no existe o ya fue procesada
            return back()->withErrors(['error' => __('messages.squads.invitation_invalid')]);
        }

        // Se cambia el estado a rechazado en la bdd
        $invitation->update(['status' => 'rejected']);

        return back()->with('success', __('messages.squads.invitation_declined'));
    }
}