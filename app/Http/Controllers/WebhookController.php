<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class WebhookController extends Controller
{
    public function handlePayPal(Request $request)
    {
        // 1. Capturamos el evento que nos manda PayPal
        $event = $request->all();

        // 2. Verificamos si es el evento de "Suscripción Activada"
        if ($event['event_type'] === 'BILLING.SUBSCRIPTION.ACTIVATED') {
            
            $resource = $event['resource'];
            $subscriptionId = $resource['id'];
            $userId = $resource['custom_id'] ?? null; // Aquí recuperamos el rastreador

            if ($userId) {
                $user = User::find($userId);

                if ($user) {
                    // Verificamos si es Cliente o Squad y lo pasamos a Pro
                    if ($user->clientProfile) {
                        $user->clientProfile->update([
                            'plan_type' => 'pro',
                            'paypal_subscription_id' => $subscriptionId
                        ]);
                    } elseif ($user->ledSquad) { // Asumiendo que el líder paga por el squad
                        $user->ledSquad->update([
                            'plan_type' => 'pro',
                            'paypal_subscription_id' => $subscriptionId
                        ]);
                    }

                    Log::info("¡Upgrade exitoso! Usuario {$userId} subió a plan PRO. Suscripción: {$subscriptionId}");
                }
            }
        }

        // Siempre debemos responder 200 OK rápido para que PayPal sepa que recibimos el mensaje
        return response()->json(['status' => 'success'], 200);
    }
}