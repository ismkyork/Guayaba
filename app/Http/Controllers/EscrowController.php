<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminMilestoneFundedNotification;


class EscrowController extends Controller
{
   /**
     * Muestra el resumen de facturación de un hito validando propiedad y Plan Pro.
     */
    public function checkout(Request $request, Milestone $milestone): Response|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $clientProfile = $user?->clientProfile;

        // Cargamos el proyecto asociado al hito para mostrarlo en la factura
        $milestone->load('project');

        // 1. Verificar que el proyecto pertenezca al cliente autenticado
        abort_if($milestone->project?->client_id !== ($clientProfile->id ?? null), 403);

        // 2. Regla Freemium: Si no es Pro, lo redirigimos a la vista de precios para mejorar su plan
        if (!$clientProfile || !$clientProfile->isPro()) {
            return redirect()->route('client.pricing')
                ->with('error', __('messages.membership.errors.escrow_requires_pro'));
        }

        return Inertia::render('Client/Checkout', [
            'milestone' => $milestone,
            'project'   => $milestone->project,
        ]);
    }
    public function fundMilestone(Request $request, Milestone $milestone): JsonResponse
    {
        /** @var User|null $user */
        $user = $request->user();
        $clientProfile = $user?->clientProfile;

        $milestone->loadMissing('project');

        // 1. Verificar que el proyecto asociado al hito pertenezca estrictamente al cliente autenticado
        abort_if(
            !$clientProfile || !$milestone->project || (int) $milestone->project->client_id !== (int) $clientProfile->id,
            403
        );

        // Regla Freemium: Validar que el cliente tenga activo el Plan Pro para usar Escrow
        if (!$clientProfile->isPro()) {
            return response()->json([
                'error' => __('messages.membership.errors.escrow_requires_pro'),
            ], 403);
        }

        $clientWallet = $clientProfile->wallet ?? null;
        $squadWallet = $milestone->project?->squad?->wallet ?? null;

        if (!$clientWallet || !$squadWallet) {
            return response()->json([
                'error' => __('messages.escrow.errors.wallet_not_found'),
            ], 422);
        }

        //  Validar que el cliente tenga fondos suficientes
        if ($clientWallet->balance_available < $milestone->amount) {
            return response()->json([
                'error' => __('messages.escrow.errors.insufficient_funds'),
            ], 422);
        }

        // 2. Transacción de Base de Datos (Si algo falla, se revierte todo)
        try {
            DB::transaction(function () use ($clientWallet, $squadWallet, $milestone) {
                // A. Descontamos del balance disponible del cliente
                $clientWallet->decrement('balance_available', $milestone->amount);

                // B. Incrementamos el balance retenido (Escrow) en la billetera del Squad
                $squadWallet->increment('balance_held', $milestone->amount);

                // C. Actualizamos el estado del hito a financiado
                $milestone->update(['status' => 'funded']);
            });
            // Notificamos a los administradores sobre el ingreso de fondos en custodia (Escrow)
            Notification::send(
                User::admins()->get(),
                new AdminMilestoneFundedNotification($milestone, 'WALLET_INTERNAL')
            );

            return response()->json([
                'success' => true,
                'message' => __('messages.escrow.success.milestone_funded'),
            ]);

        } catch (\Exception $e) {
            Log::error("Error en fundMilestone para el hito {$milestone->id}: {$e->getMessage()}");

            return response()->json([
                'success' => false,
                'error'   => __('messages.escrow.errors.processing_error'),
            ], 500);
        }
    }
/**
     * Genera una orden de cobro en PayPal para financiar un hito en Escrow (Exclusivo para Clientes Pro).
     */
    public function payWithPayPal(Request $request, Milestone $milestone): JsonResponse
    {   

        /** @var User $user */
        $user = $request->user();
        $clientProfile = $user->clientProfile;

        // Regla Freemium: Solo los clientes con Plan Pro pueden acceder a la pasarela segura Escrow
        if (!$clientProfile || !$clientProfile->isPro()) {
            return response()->json([
                'error' => __('messages.membership.errors.escrow_requires_pro'),
            ], 403);
        }

        // Inicializamos y autenticamos el cliente oficial de PayPal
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
            'purchase_units' => [
                0 => [
                    'reference_id' => 'MILESTONE_' . $milestone->id,
                    'amount' => [
                        'currency_code' => 'USD',
                        'value'         => number_format((float) $milestone->amount, 2, '.', ''),
                    ],
                    'description' => 'Anticipo Escrow - ' . ($milestone->project?->title ?? 'Proyecto'),
                ],
            ],
        ]);

        // Si PayPal aprueba la creación, buscamos el link de pago
        if (!empty($response['id']) && !empty($response['links'])) {
            foreach ($response['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return response()->json([
                        'success'      => true,
                        'checkout_url' => $link['href'],
                    ]);
                }
            }
        }

        return response()->json([
            'error' => __('messages.escrow.errors.order_creation_failed'),
        ], 500);
    }

// 1. EL MÉTODO DE CAPTURA (Cuando el cliente regresa feliz de PayPal)
    public function capturePayPalPayment(Request $request, Milestone $milestone)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        // PayPal nos envía este token por la URL cuando el cliente regresa
        $token = $request->query('token');

        // ¡Le ordenamos a PayPal que capture el dinero real!
        $response = $provider->capturePaymentOrder($token);

        // Verificamos que el pago se haya completado exitosamente
        if (isset($response['status']) && $response['status'] == 'COMPLETED') {

            // Extraemos el ID de transacción real de PayPal para auditoría
            $paypalTransactionId = $response['purchase_units'][0]['payments']['captures'][0]['id'] ?? 'PAYPAL_REF_UNKNOWN';
            
            try {
                DB::transaction(function () use ($milestone, $paypalTransactionId) {
                    // A. Marcamos el hito como financiado y registramos la referencia de auditoría
                    $milestone->update([
                        'status'         => 'funded',
                        'transaction_id' => $paypalTransactionId,
                    ]);

                    // B. Acreditamos los fondos en el saldo retenido (Escrow) de la billetera del Squad
                    $squadWallet = $milestone->project?->squad?->wallet;
                    if ($squadWallet) {
                        $squadWallet->increment('balance_held', $milestone->amount);
                    }

                    // C. Si el proyecto estaba abierto o asignado, al recibir el depósito pasa automáticamente a 'in_progress'
                    if ($milestone->project && in_array($milestone->project->status, ['open', 'matched', 'contract_signed'])) {
                        $milestone->project->update(['status' => 'in_progress']);
                    }
                });

                // Notificamos a los administradores sobre el ingreso de fondos en custodia (Escrow)
                Notification::send(
                    User::admins()->get(),
                    new AdminMilestoneFundedNotification($milestone, $paypalTransactionId)
                );

                // Redirigimos al cliente a la vista de su proyecto en el Frontend (Vue)
                return redirect()->route('client.projects')
                    ->with('success', __('messages.escrow.success.paypal_completed', [
                        'amount' => number_format((float) $milestone->amount, 2),
                    ]));
            } catch (\Exception $e) {
                Log::critical("Fallo en BD tras cobro de PayPal. Milestone: {$milestone->id}. Error: {$e->getMessage()}");

                return redirect()->route('client.projects')
                    ->with('error', __('messages.escrow.errors.internal_error_after_payment'));
            }
        }
        
        // Si el status no fue COMPLETED
       return redirect()->route('client.projects')
            ->with('error', __('messages.escrow.errors.payment_not_completed'));
    }

    //  EL MÉTODO DE CANCELACIÓN (Si el cliente se arrepiente y cierra la ventana de PayPal)
    public function cancelPayPalPayment(Request $request, Milestone $milestone): RedirectResponse
    {
        return redirect()->route('client.projects')
            ->with('error', __('messages.escrow.errors.payment_cancelled'));
    }
}