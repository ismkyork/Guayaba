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
use \App\Notifications\SquadInvitationRejectedNotification;
use \App\Notifications\SquadInvitationAcceptedNotification;
use \App\Notifications\SquadMemberExpelledNotification;
use Illuminate\Notifications\DatabaseNotification;
use App\Notifications\SquadInvitationNotification;
use App\Http\Requests\StoreSquadInvitationRequest;
use App\Http\Requests\DestroySquadMemberRequest;
use App\Http\Requests\UpdateSquadRoleRequest;

class SquadMemberController extends Controller
{
    
    // 1. Registro y generación de invitaciones (Envío de correo)
 public function store(StoreSquadInvitationRequest $request)
    {
        $data = $request->validated();
        $squad = Squad::findOrFail($data['squad_id']);
        $currentMembersCount = $squad->members()->count() + 1; 

        if ($currentMembersCount >= 5) {
            return back()->withErrors(['email' => 'Operación rechazada: Tu escuadrón ya está lleno (Máximo 5 integrantes).']);
        }

        // 1. Buscamos si el correo ya pertenece a un usuario de Guayaba
        $targetUser = User::where('email', $data['email'])->first();

        // =========================================================
        // CAMINO A: EL USUARIO YA ESTÁ REGISTRADO EN LA PLATAFORMA
        // =========================================================
        if ($targetUser) {
            
            // REGLA KYC (Solo aplica si existe):
            if (!$targetUser->kyc_verified) {
                return back()->withErrors(['email' => 'Operación rechazada: Este desarrollador está registrado pero no ha verificado su identidad (KYC).']);
            }

            // REGLA DE DUPLICIDAD: ¿Ya está adentro?
            $isLeader = $squad->leader_user_id === $targetUser->id;
            $isMember = $squad->members()->where('users.id', $targetUser->id)->exists();

            if ($isLeader || $isMember) {
                return back()->withErrors(['email' => 'Este desarrollador ya forma parte de tu escuadrón.']);
            }
        }

        // =========================================================
        // REGLA UNIVERSAL (Para registrados y novatos): Control de Spam
        // =========================================================
        $hasPending = SquadInvitation::where('squad_id', $squad->id)
            ->where('email', $data['email'])
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return back()->withErrors(['email' => 'Ya existe una invitación pendiente enviada a este correo.']);
        }

        // Despachamos la orden para ambos mundos:
        $token = Str::random(32);
        
        SquadInvitation::create([
            'squad_id' => $squad->id,
            'email'    => $data['email'],
            'token'    => $token,
            'status'   => 'pending',
        ]);

        // El Mail sale SIEMPRE (tenga cuenta o no):
        Mail::to($data['email'])->send(new SquadInvitationMail($squad, $token));

        // La campanita de la app se toca SOLO si el usuario existe:
        if ($targetUser) {
            $targetUser->notify(new \App\Notifications\SquadInvitationNotification($squad, $request->user(), $token));
        }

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

   // 2. Validación de token y unión al equipo (Recepción)
    public function accept(string $token)
    {
        $invitation = SquadInvitation::where('token', $token)
            ->where('status', 'pending')
            // Solo acepta tokens que hayan nacido hace 24 horas o menos
            ->where('created_at', '>=', now()->subHours(24))
            ->first();

        if (!$invitation) {
            return redirect()->route('squads.index')->withErrors(['error' => 'La invitación no existe o ha caducado (Límite de 24 horas).']);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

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
        // =========================================================
        // CANDADO AL ACEPTAR: POR SI ENVIÓ MUCHAS INVITACIONES
        // =========================================================
        $squad = Squad::find($invitation->squad_id);
        $currentMembersCount = $squad->members()->count() + 1;

        if ($currentMembersCount >= 5) {
            return redirect()->route('squads.index')->withErrors(['error' => 'No puedes unirte. Este escuadrón ya alcanzó su límite máximo de 5 integrantes.']);
        }
        // Agrega el squad al usuario
        $user->squads()->syncWithoutDetaching([$invitation->squad_id]);

        // Marca la invitación como utilizada
        $invitation->update(['status' => 'accepted']);

        // =========================================================
        // HIGIENE MODERNA: Tatuamos 'outcome' en vez de borrar
        // =========================================================
        $notification = $user->notifications()
            ->where('data->type', 'squad_invitation')
            ->where('data->payload->squad_id', $invitation->squad_id)
            ->first();

        if ($notification) {
            $data = $notification->data;
            $data['outcome'] = 'accepted'; // <--- INGLÉS PURO
            $notification->data = $data;
            $notification->save();
            $notification->markAsRead();
        }
        $squad = Squad::find($invitation->squad_id);
        if ($squad) {
            $leader = User::find($squad->leader_user_id);
            if ($leader) {
                $leader->notify(new SquadInvitationAcceptedNotification($squad, $user));
            }
        }

        return redirect()->route('squads.index')->with('success', __('messages.squads.welcome'));
    }
   // 3. Eliminar (Expulsar) a un miembro del escuadrón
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
        //Notificación de que fue expulsado
        $user->notify(new SquadMemberExpelledNotification($squad));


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
   public function reject(Squad $squad)
    {
        $user = Auth::user();
        $invitation = SquadInvitation::where('squad_id', $squad->id)
            ->where('email', $user->email)
            ->where('status', 'pending')
            ->first();

        if (!$invitation) {
            return back()->withErrors(['error' => __('messages.squads.invitation_invalid')]);
        }

        // Se cambia el estado a rechazado en la bdd
        $invitation->update(['status' => 'rejected']);

        // =========================================================
        // HIGIENE MODERNA: Tatuamos 'outcome' también al rechazar
        // =========================================================
        $notification = $user->notifications()
            ->where('data->type', 'squad_invitation')
            ->where('data->payload->squad_id', $squad->id)
            ->first();

        if ($notification) {
            $data = $notification->data;
            $data['outcome'] = 'rejected'; // <--- INGLÉS PURO
            $notification->data = $data;
            $notification->save();
            $notification->markAsRead();
        }
        $leader = User::find($squad->leader_user_id);
        if ($leader) {
            $leader->notify(new SquadInvitationRejectedNotification($squad, $user));
        }

        return back()->with('success', __('messages.squads.invitation_declined'));
    }
    public function acceptTerms(Request $request, int $squadId)
    {   
      
        $user = auth()->user();

        // Validar que el usuario realmente sea parte del squad antes de intentar actualizar
        if (!$user->squads()->where('squad_id', $squadId)->exists()) {
            return back()->withErrors(['error' => 'No perteneces a este escuadrón.']);
        }
    
        // Actualizamos la columna 'accepted' en la tabla pivote
        $user->squads()->updateExistingPivot($squadId, [
            'accepted' => true
        ]);

        return back()->with('success', 'Has aceptado los términos del proyecto.');
    }
}