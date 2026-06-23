<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SquadInvitation;

class EnsureInvitationIsActivated
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->routeIs('logout') || !$request->user()) {
        return $next($request);
        }

        $user = $request->user();
        $isVerified = (bool) $user->kyc_verified;


        // Buscamos si el usuario tiene alguna invitación en estado 'pending'
        $hasPendingInvitation = SquadInvitation::where('email', $user->email)
                ->where('status', 'pending')
                ->exists();
        

        //  Si tiene invitación pendiente Y no está verificado
        if ($hasPendingInvitation && (!$isVerified || !$user->kycProfile()->exists())) {
            return redirect()->route('kyc.verify')
                ->with('error', 'Debes completar tu verificación para activar tu Squad.');
        }

        // SI YA ESTÁ VERIFICADO Y TIENE INVITACIÓN: Activamos la unión
        if ($isVerified && $user->kycProfile()->exists() && $hasPendingInvitation) {
            $invitation = SquadInvitation::where('email', $user->email)
                ->where('status', 'pending')->first();
            if ($invitation) {
                $user->squads()->attach($invitation->squad_id);
                $invitation->update(['status' => 'accepted']);
            }
        }
    

        return $next($request);
    }
}
