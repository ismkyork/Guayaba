<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    /**
     * Obtiene el token de acceso de PayPal
     */
    private function getPayPalAccessToken()
    {
        // Llamamos a las variables desde la caché de configuración
        $clientId = config('services.paypal.client_id');
        $secret = config('services.paypal.secret');
        
        $baseUrl = config('services.paypal.mode') === 'sandbox' 
            ? 'https://api-m.sandbox.paypal.com' 
            : 'https://api-m.paypal.com';

        $response = Http::asForm()
            ->withBasicAuth($clientId, $secret)
            ->post("{$baseUrl}/v1/oauth2/token", [
                'grant_type' => 'client_credentials',
            ]);

        return $response->json('access_token');
    }

    /**
     * Genera el enlace de suscripción para el usuario
     */
    public function createSubscription(Request $request)
    {
        $user = auth()->user();
        $accessToken = $this->getPayPalAccessToken();
        $baseUrl = config('services.paypal.mode') === 'sandbox' 
            ? 'https://api-m.sandbox.paypal.com' 
            : 'https://api-m.paypal.com';

        // Creamos la orden de suscripción en PayPal
        $response = Http::withToken($accessToken)
            ->post("{$baseUrl}/v1/billing/subscriptions", [
                'plan_id' => config('services.paypal.plan_id'),
                'custom_id' => (string) $user->id,
                'subscriber' => [
                    'name' => [
                        'given_name' => $user->name,
                        'surname' => $user->last_name,
                    ],
                    'email_address' => $user->email,
                ],
                'application_context' => [
                    'brand_name' => 'Guayaba Pro',
                    'shipping_preference' => 'NO_SHIPPING',
                    'user_action' => 'SUBSCRIBE_NOW',
                    // Rutas a donde PayPal devolverá al usuario
                    'return_url' => route('subscription.success'),
                    'cancel_url' => route('subscription.cancel'),
                ]
            ]);

        if ($response->successful()) {
            $links = $response->json('links');
            $approveLink = collect($links)->firstWhere('rel', 'approve')['href'];
            
            // Devolvemos el link a Vue para que redirija al usuario a PayPal
            return response()->json([
                'success' => true,
                'checkout_url' => $approveLink
            ]);
        }

        Log::error('Error creando suscripción PayPal: ', $response->json());
        
        return response()->json([
            'success' => false,
            'message' => 'No pudimos conectar con PayPal en este momento.'
        ], 500);
    }
}