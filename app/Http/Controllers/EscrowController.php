<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\User;
use App\Notifications\AdminMilestoneFundedNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;
use Srmklive\PayPal\Services\PayPal as PayPalClient;


class EscrowController extends Controller
{
   /**
     * Muestra el resumen de facturación de un hito validando propiedad y Plan Pro.
     */
    public function checkout(Milestone $milestone): Response|RedirectResponse
    {
        // Evitar cobros duplicados: solo se abre el checkout si el hito sigue pendiente
        if (!$milestone->isPending()) {
            return redirect()->route('client.projects')
                ->with('error', __('messages.escrow.errors.already_funded'));
        }

        $milestone->loadMissing('project');

        return Inertia::render('Client/Checkout', [
            'milestone' => $milestone,
            'project'   => $milestone->project,
        ]);
    }
    /**
     * Financia un hito usando el saldo disponible en la billetera interna del cliente.
     */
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

        // Respaldo de autorización mediante MilestonePolicy
        if ($user->cannot('pay', $milestone)) {
            return response()->json([
                'success' => false,
                'error' => __('messages.escrow.errors.unauthorized'),
            ], 403);
        }

        // Regla Freemium: Validar que el cliente tenga activo el Plan Pro para usar Escrow
        if (!$clientProfile->isPro()) {
            return response()->json([
                'success' => false,
                'error' => __('messages.membership.errors.escrow_requires_pro'),
            ], 403);
        }

        if (!$milestone->isPending()) {
            return response()->json([
                'success' => false,
                'error'   => __('messages.escrow.errors.already_funded'),
            ], 409);
        }

        try {
            // Transacción atómica con bloqueo de filas (lockForUpdate) para evitar condiciones de carrera
            $result = DB::transaction(function () use ($clientProfile, $milestone): array {
                $lockedMilestone = Milestone::with('project.squad')
                    ->whereKey($milestone->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Reconfirmación bajo bloqueo ante peticiones simultáneas
                if (!$lockedMilestone->isPending()) {
                    return ['status' => 409, 'error' => __('messages.escrow.errors.already_funded')];
                }

                $clientWallet = $clientProfile->wallet()->lockForUpdate()->first();
                $squadWallet = $lockedMilestone->project?->squad?->wallet()->lockForUpdate()->first();

                if (!$clientWallet || !$squadWallet) {
                    return ['status' => 422, 'error' => __('messages.escrow.errors.wallet_not_found')];
                }

                if ($clientWallet->balance_available < $lockedMilestone->amount) {
                    return ['status' => 422, 'error' => __('messages.escrow.errors.insufficient_funds')];
                }

                // A. Descontar del saldo disponible del cliente
                $clientWallet->decrement('balance_available', $lockedMilestone->amount);

                // B. Acreditar en el saldo retenido (Escrow) del Squad
                $squadWallet->increment('balance_held', $lockedMilestone->amount);

                // C. Actualizar estado del hito a financiado
                $lockedMilestone->update(['status' => Milestone::STATUS_FUNDED]);

                return ['status' => 200, 'milestone' => $lockedMilestone];
            });

            if ($result['status'] !== 200) {
                return response()->json([
                    'success' => false,
                    'error'   => $result['error'],
                ], $result['status']);
            }

            // Notificar a los administradores sobre los fondos depositados en custodia
            Notification::send(
                User::admins()->get(),
                new AdminMilestoneFundedNotification($result['milestone'], 'WALLET_INTERNAL')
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
    public function payWithPayPal(Milestone $milestone): JsonResponse
    {   

        // Evitar generar una orden de cobro si el hito ya fue financiado
        if (!$milestone->isPending()) {
            return response()->json([
                'success' => false,
                'error'   => __('messages.escrow.errors.already_funded'),
            ], 409);
        }

        $milestone->loadMissing('project');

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
            'success' => false,
            'error' => __('messages.escrow.errors.order_creation_failed'),
        ], 500);
    }

//  EL MÉTODO DE CAPTURA (Cuando el cliente regresa feliz de PayPal)
    public function capturePayPalPayment(Request $request, Milestone $milestone): RedirectResponse
    {
        // Evitar doble captura si el usuario recarga la URL de retorno de PayPal
        if (!$milestone->isPending()) {
            return redirect()->route('client.projects')
                ->with('error', __('messages.escrow.errors.already_funded'));
        }

        // PayPal nos envía este token por la URL cuando el cliente regresa
        $token = $request->query('token');
        if (!$token) {
            return redirect()->route('client.projects')
                ->with('error', __('messages.escrow.errors.payment_not_completed'));
        }
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        // Capturar el pago real en PayPal
        $response = $provider->capturePaymentOrder($token);

       if (($response['status'] ?? null) === 'COMPLETED') {
            $paypalTransactionId = $response['purchase_units'][0]['payments']['captures'][0]['id']
                ?? 'PAYPAL_REF_UNKNOWN';

            try {
                $processed = DB::transaction(function () use ($milestone, $paypalTransactionId): bool {
                    // Bloqueo pesimista sobre el hito para garantizar acreditación única
                    $lockedMilestone = Milestone::with('project.squad')
                        ->whereKey($milestone->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (!$lockedMilestone->isPending()) {
                        return false;
                    }

                    // A. Marcar el hito como financiado y registrar la referencia de PayPal
                    $lockedMilestone->update([
                        'status'         => Milestone::STATUS_FUNDED,
                        'transaction_id' => $paypalTransactionId,
                    ]);

                    // B. Acreditar los fondos en el saldo retenido (Escrow) de la billetera del Squad
                    $squadWallet = $lockedMilestone->project?->squad?->wallet()->lockForUpdate()->first();
                    if ($squadWallet) {
                        $squadWallet->increment('balance_held', $lockedMilestone->amount);
                    }

                    // C. Pasar el proyecto a 'in_progress' si aún no había comenzado
                    if (
                        $lockedMilestone->project
                        && in_array($lockedMilestone->project->status, ['open', 'matched', 'contract_signed'], true)
                    ) {
                        $lockedMilestone->project->update(['status' => 'in_progress']);
                    }

                    return true;
                });

                if (!$processed) {
                    return redirect()->route('client.projects')
                        ->with('error', __('messages.escrow.errors.already_funded'));
                }

                // Notificar a los administradores sobre el ingreso de fondos en custodia
                Notification::send(
                    User::admins()->get(),
                    new AdminMilestoneFundedNotification($milestone->fresh('project'), $paypalTransactionId)
                );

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

        return redirect()->route('client.projects')
            ->with('error', __('messages.escrow.errors.payment_not_completed'));
    }

    //  EL MÉTODO DE CANCELACIÓN (Si el cliente se arrepiente y cierra la ventana de PayPal)
    public function cancelPayPalPayment(Milestone $milestone): RedirectResponse
    {
        return redirect()->route('client.projects')
            ->with('error', __('messages.escrow.errors.payment_cancelled'));
    }
}