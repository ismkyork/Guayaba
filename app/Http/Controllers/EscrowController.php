<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Models\Milestone;
use App\Models\Wallet;
use \Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EscrowController extends Controller
{
    public function fundMilestone(Request $request, Milestone $milestone)
    {
        // Asegúrate de que las relaciones de Eloquent ($user->client->wallet) estén creadas en los modelos
        $clientWallet = auth()->user()->client->wallet;

        // 1. Validar que el cliente tenga fondos suficientes
        if ($clientWallet->balance_available < $milestone->amount) {
            return response()->json(['error' => 'Fondos insuficientes en la billetera.'], 422);
        }

        // 2. Transacción de Base de Datos (Si algo falla, se revierte todo)
        DB::beginTransaction();
        try {
            // A. Descontamos del balance disponible del cliente
            $clientWallet->decrement('balance_available', $milestone->amount);

            // B. Sumamos ese dinero al balance retenido (Escrow) del Squad
            $squadWallet = $milestone->project->squad->wallet;
            $squadWallet->increment('balance_held', $milestone->amount);

            // C. Marcamos el hito como financiado
            $milestone->update(['status' => 'funded']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Hito financiado con éxito. Fondos en Escrow.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error' => 'Error al procesar el pago seguro.',
                'detalle' => $e->getMessage() // Útil para debugear en local
            ], 500);
        }
    }

    public function payWithPayPal(Request $request, Milestone $milestone)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken(); // Autenticación silenciosa con PayPal

        // Creamos la orden de cobro
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                // A dónde regresará el cliente tras pagar (las crearemos luego)
                "return_url" => route('paypal.success', ['milestone' => $milestone->id]),
                "cancel_url" => route('paypal.cancel', ['milestone' => $milestone->id]),
                "user_action" => "PAY_NOW" // Muestra el botón "Pagar Ahora" directo
            ],
            "purchase_units" => [
                0 => [
                    "reference_id" => "MILESTONE_" . $milestone->id,
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => number_format($milestone->amount, 2, '.', '')
                    ],
                    "description" => "Anticipo 50% - " . $milestone->project->title
                ]
            ]
        ]);

        // Si PayPal aprueba la creación, buscamos el link de pago
        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    // Devolvemos esta URL a Vue para que redirija al cliente
                    return response()->json([
                        'success' => true,
                        'checkout_url' => $links['href']
                    ]);
                }
            }
        }

        return response()->json(['error' => 'No se pudo generar la orden de pago.'], 500);
    }

// 1. EL MÉTODO DE CAPTURA (Cuando el cliente regresa feliz de PayPal)
    public function capturePayPalPayment(Request $request, Milestone $milestone)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        // PayPal nos envía este token por la URL cuando el cliente regresa
        $token = $request->get('token'); 

        // ¡Le ordenamos a PayPal que capture el dinero real!
        $response = $provider->capturePaymentOrder($token);

        // Verificamos que el pago se haya completado exitosamente
        if (isset($response['status']) && $response['status'] == 'COMPLETED') {

            // Extraemos el ID de transacción real de PayPal para auditoría
            $paypalTransactionId = $response['purchase_units'][0]['payments']['captures'][0]['id'] ?? 'PAYPAL_REF_UNKNOWN';
            
            // Iniciamos la transacción segura en nuestra BD
            DB::beginTransaction();
            try {
                // A. Cambiamos el estado del hito a "financiado"
                $milestone->update(['status' => 'funded', 'transaction_id' => $paypalTransactionId]);

                // B. Guardamos el dinero en el Escrow (retenido) de la billetera del Squad
                $squadWallet = $milestone->project->squad->wallet; 
                
                if ($squadWallet) {
                    $squadWallet->increment('balance_held', $milestone->amount);
                }

                // C. Si el pago es exitoso, el proyecto arranca automáticamente.
                if (in_array($milestone->project->status, ['matched', 'contract_signed'])) {
                    $milestone->project->update(['status' => 'in_progress']);
                }

                DB::commit();

                // Redirigimos al cliente a la vista de su proyecto en el Frontend (Vue)
                // Asegúrate de que el nombre de esta ruta coincida con el que tienes en web.php
                return redirect()->route('projects.show', $milestone->project_id)
                    ->with('success', '¡Pago de $'. number_format($milestone->amount, 2) .' completado! Los fondos están seguros en Escrow.');

                

            } catch (\Exception $e) {
                DB::rollBack();
                // Si la BD falla, el dinero está en PayPal pero no en Guayaba. 
                // Aquí en el futuro puedes agregar logs para auditoría.
                Log::critical("Fallo BD tras cobro de PayPal. Milestone: {$milestone->id}. Error: {$e->getMessage()}");

                return redirect()->route('projects.show', $milestone->project_id)
                    ->with('error', 'El pago se procesó, pero hubo un error interno. Contacte a soporte.');
                
            }
            
        }

        
        // Si el status no fue COMPLETED
        return redirect()->route('projects.show', $milestone->project_id)
            ->with('error', 'El pago no pudo ser procesado por PayPal.');
       
    }

    // 2. EL MÉTODO DE CANCELACIÓN (Si el cliente se arrepiente y cierra la ventana de PayPal)
    public function cancelPayPalPayment(Request $request, Milestone $milestone)
    {
        return redirect()->route('projects.show', $milestone->project_id)
            ->with('error', 'Has cancelado el proceso de pago seguro.');
    }
}