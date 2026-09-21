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
        
        //Tiene invitación pero no está verificado
        if ($hasPendingInvitation && !$isVerified) {
            return redirect()->route('kyc.verify')
                ->with('error', 'Debes completar tu verificación de identidad (KYC) para activar tu Squad.');
        }

        return $next($request);
    }
}
