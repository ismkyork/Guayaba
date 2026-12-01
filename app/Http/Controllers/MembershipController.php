<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Squad;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AdminProSubscriptionNotification;

class MembershipController extends Controller
{
    public const PRO_PLAN_PRICE = 19.99;
    /**
     * Muestra el estado actual de la membresía y los beneficios según el rol (Cliente o Squad).
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        $roleName = $user->role?->name;

        // Si el usuario tiene rol de Cliente, obtenemos su perfil y las capacidades de su plan
        if ($roleName === 'client') {
            $client = $user->clientProfile;

            return Inertia::render('Membership/Index', [
                'entityType' => 'client',
                'currentPlan' => $client?->plan_type ?? Client::PLAN_ESENCIAL,
                'capabilities' => $client ? $client->getPlanCapabilities() : [],
                'subscriptionId' => $client?->paypal_subscription_id ?? $client?->stripe_customer_id,
            ]);
        }

        // Si el usuario es Desarrollador, buscamos el Squad que lidera o al que pertenece como miembro
        $squad = Squad::where('leader_user_id', $user->id)->first()
            ?? $user->squads()->first();

        return Inertia::render('Membership/Index', [
            'entityType' => 'squad',
            'isLeader' => $squad && $squad->leader_user_id === $user->id,
            'currentPlan' => $squad?->plan_type ?? Squad::PLAN_ESENCIAL,
            'capabilities' => $squad ? $squad->getPlanCapabilities() : [],
            'subscriptionId' => $squad?->paypal_subscription_id ?? $squad?->stripe_customer_id,
        ]);
    }

    /**
     * Muestra la pantalla informativa de planes y precios (Accesible para cualquier usuario o visitante).
     */
    public function pricing(Request $request): Response
    {
        $user = $request->user();
        $client = $user?->clientProfile;
        $squad = $user ? (Squad::where('leader_user_id', $user->id)->first() ?? $user->squads()->first()) : null;

        // Determinamos el plan actual según si quien consulta es cliente, squad o visitante público
        $currentPlan = $client?->plan_type ?? $squad?->plan_type ?? Client::PLAN_ESENCIAL;
        $isPro = ($client && $client->isPro()) || ($squad && $squad->isPro());
        $proEndsAt = $client?->pro_ends_at ?? $squad?->pro_ends_at;
        $canRestoreFree = ($client && $client->hasActiveBillingCycle()) || ($squad && $squad->hasActiveBillingCycle());

        return Inertia::render('Client/Pricing', [
            'currentPlan'  => $currentPlan,
            'isPro'        => $isPro,
            'canRestoreFree' => $canRestoreFree,
            'proEndsAt'      => $proEndsAt ? $proEndsAt->format('d/m/Y') : null,
            'capabilities' => $client ? $client->getPlanCapabilities() : ($squad ? $squad->getPlanCapabilities() : []),
        ]);
    }

    /**
     * Genera la orden de cobro en PayPal ($19.99 USD) cuando el usuario presiona "Mejorar a Pro" en Pricing.vue.
     */
    public function createPayPalSubscription(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $roleName = $user->role?->name;

        // Validamos que la entidad exista y no sea ya Pro antes de enviarlo a PayPal
        if ($roleName === 'client') {
            $client = $user->clientProfile;
            if (!$client) {
                return response()->json(['error' => __('messages.membership.errors.incomplete_client_profile')], 422);
            }
            if ($client->isPro()) {
                return response()->json(['error' => __('messages.membership.errors.client_already_pro')], 422);
            }

            // REGLA FINANCIERA: Si ya pagó este mes y aún no vence su fecha de corte, reactivamos sin cobrar doble
            if ($client->hasActiveBillingCycle()) {
                $client->update(['plan_type' => Client::PLAN_PRO]);
                session()->flash('success', __('messages.membership.success.client_restored', [
                    'date' => $client->pro_ends_at->format('d/m/Y'),
                ]));

                return response()->json([
                    'success'      => true,
                    'restored'     => true,
                    'checkout_url' => route('client.dashboard'),
                ]);
            }
        } elseif ($roleName === 'squad_member') {
            $squad = Squad::where('leader_user_id', $user->id)->first();
            if (!$squad) {
                return response()->json(['error' => __('messages.membership.errors.only_leader_can_upgrade')], 403);
            }
            if ($squad->isPro()) {
                return response()->json(['error' => __('messages.membership.errors.squad_already_pro')], 422);
            }

            // REGLA FINANCIERA: Si el Squad ya pagó este mes y sigue vigente, reactivamos sin cobrar doble
            if ($squad->hasActiveBillingCycle()) {
                $squad->update(['plan_type' => Squad::PLAN_PRO]);
                session()->flash('success', __('messages.membership.success.squad_restored', [
                    'date' => $squad->pro_ends_at->format('d/m/Y'),
                ]));

                return response()->json([
                    'success'      => true,
                    'restored'     => true,
                    'checkout_url' => route('dev.dashboard'),
                ]);
            }
        } else {
            return response()->json(['error' => __('messages.membership.errors.role_not_supported')], 403);
        }

        // Inicializamos el cliente oficial de PayPal
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->createOrder([
            'intent' => 'CAPTURE',
            'application_context' => [
                'return_url'  => route('subscription.paypal.success'),
                'cancel_url'  => route('subscription.paypal.cancel'),
                'user_action' => 'PAY_NOW',
            ],
            'purchase_units' => [
                0 => [
                    'reference_id' => 'PRO_PLAN_USER_' . $user->id,
                    'amount' => [
                        'currency_code' => 'USD',
                        'value'         => number_format(self::PRO_PLAN_PRICE, 2, '.', ''),
                    ],
                    'description' => 'Suscripción Mensual Plan Pro - Guayaba',
                ],
            ],
        ]);

        if (!empty($response['id']) && !empty($response['links'])) {
            foreach ($response['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return response()->json([
                        'success'      => true,
                        'restored'     => false,
                        'checkout_url' => $link['href'],
                    ]);
                }
            }
        }

        return response()->json([
            'success' => false,
            'error'   => __('messages.escrow.errors.order_creation_failed'),
        ], 500);
    }

    /**
     * Captura el pago de PayPal de la membresía y actualiza el registro a 'pro' en la base de datos.
     */
    public function capturePaypalSubscription(Request $request): RedirectResponse
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $token = $request->query('token');
        $response = $provider->capturePaymentOrder($token);

        if (isset($response['status']) && $response['status'] === 'COMPLETED') {
            $paypalReference = $response['purchase_units'][0]['payments']['captures'][0]['id']
                ?? ('SUB-PAYPAL-' . strtoupper(Str::random(10)));

            /** @var User $user */
            $user = $request->user();
            $roleName = $user->role?->name;

            try {
                if ($roleName === 'client' && $user->clientProfile) {
                    DB::transaction(function () use ($user, $paypalReference) {
                        $user->clientProfile->update([
                            'plan_type'              => Client::PLAN_PRO,
                            'paypal_subscription_id' => $paypalReference,
                            'pro_ends_at'            => now()->addMonth(),
                        ]);
                    });

                    // Notificamos a los administradores sobre la nueva suscripción Pro del cliente
                    Notification::send(
                        User::admins()->get(),
                        new AdminProSubscriptionNotification($user->name . ' ' . $user->last_name, 'client', $paypalReference, $user->id)
                    );

                    return redirect()->route('client.dashboard')
                        ->with('success', __('messages.membership.success.client_upgraded'));
                }

                if ($roleName === 'squad_member') {
                    $squad = Squad::where('leader_user_id', $user->id)->first();
                    if ($squad) {
                        DB::transaction(function () use ($squad, $paypalReference) {
                            $squad->update([
                                'plan_type'              => Squad::PLAN_PRO,
                                'paypal_subscription_id' => $paypalReference,
                                'pro_ends_at'            => now()->addMonth(),
                            ]);
                        });

                        // Notificamos a los administradores sobre la nueva suscripción Pro del escuadrón
                        Notification::send(
                            User::admins()->get(),
                            new AdminProSubscriptionNotification($squad->squad_name, 'squad', $paypalReference, $squad->id)
                        );

                        return redirect()->route('dev.dashboard')
                            ->with('success', __('messages.membership.success.squad_upgraded'));
                    }
                }
            } catch (\Exception $e) {
                Log::critical("Fallo en BD tras cobro de Membresía Pro en PayPal. Usuario: {$user->id}. Error: {$e->getMessage()}");
                return redirect()->route('client.pricing')
                    ->with('error', __('messages.escrow.errors.internal_error_after_payment'));
            }
        }

        return redirect()->route('client.pricing')
            ->with('error', __('messages.escrow.errors.payment_not_completed'));
    }

    /**
     * Gestiona la cancelación de la ventana de PayPal durante la compra del Plan Pro.
     */
    public function cancelPayPalSubscription(): RedirectResponse
    {
        return redirect()->route('client.pricing')
            ->with('error', __('messages.escrow.errors.payment_cancelled'));
    } 
    /**
     * Procesa la mejora de la membresía al Plan PRO validando el rol y registrando la referencia de pago.
     */
    public function upgrade(Request $request): RedirectResponse
    {
        // Validamos los datos provenientes de la pasarela o confirmación de suscripción
        $validated = $request->validate([
            'payment_provider' => ['nullable', 'string', 'in:paypal,stripe,manual'],
            'subscription_reference' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $roleName = $user->role?->name;
        $provider = $validated['payment_provider'] ?? 'paypal';
        $reference = $validated['subscription_reference'] ?? 'SUB-' . strtoupper(Str::random(12));

        // Delegamos la actualización según el rol del usuario autenticado
        if ($roleName === 'client') {
            return $this->upgradeClientMembership($user, $provider, $reference);
        }

        if ($roleName === 'squad_member') {
            return $this->upgradeSquadMembership($user, $provider, $reference);
        }

        return back()->withErrors(['error' => __('messages.membership.errors.role_not_supported')]);
    }
   /**
     * Cancela la suscripción Pro activa y regresa la entidad al Plan Esencial (Gratis).
     */
    public function downgrade(Request $request): RedirectResponse
    {
        $user = $request->user();
        $roleName = $user->role?->name;

        if ($roleName === 'client') {
            return $this->downgradeClientMembership($user);
        }

        if ($roleName === 'squad_member') {
            return $this->downgradeSquadMembership($user);
        }

        return back()->withErrors(['error' => __('messages.membership.errors.role_not_supported')]);
    }

    /**
     * Activa el Plan Pro en el perfil del Cliente dentro de una transacción segura.
     */
    private function upgradeClientMembership(User $user, string $provider, string $reference): RedirectResponse
    {
        $client = $user->clientProfile;

        // Verificamos que el cliente haya completado su perfil antes de asociar una suscripción
        if (!$client) {
            return back()->withErrors([
                'error' => __('messages.membership.errors.incomplete_client_profile'),
            ]);
        }

        // Evitamos cargos o actualizaciones duplicadas si ya es Pro
        if ($client->isPro()) {
            return back()->with('error', __('messages.membership.errors.client_already_pro'));
        }

        DB::transaction(function () use ($client, $provider, $reference) {
            $client->update([
                'plan_type' => Client::PLAN_PRO,
                'paypal_subscription_id' => $provider === 'paypal' ? $reference : $client->paypal_subscription_id,
                'stripe_customer_id' => $provider === 'stripe' ? $reference : $client->stripe_customer_id,
                'pro_ends_at' => $client->hasActiveBillingCycle() ? $client->pro_ends_at : now()->addMonth(),
            ]);
        });

        // Notificamos a los administradores sobre la nueva suscripción Pro del cliente
        Notification::send(
            User::admins()->get(),
            new AdminProSubscriptionNotification($user->name . ' ' . $user->last_name, 'client', $reference, $user->id)
        );

        return back()->with('success', __('messages.membership.success.client_upgraded'));
    }
    /**
     * Activa el Plan Pro en el Squad validando que la solicitud provenga exclusivamente de su líder.
     */
    private function upgradeSquadMembership(User $user, string $provider, string $reference): RedirectResponse
    {
        $squad = Squad::where('leader_user_id', $user->id)->first();

        // Regla de negocio: Solo el líder del equipo tiene permisos para administrar la suscripción
        if (!$squad) {
            return back()->withErrors([
                'error' => __('messages.membership.errors.only_leader_can_upgrade'),
            ]);
        }

        if ($squad->isPro()) {
            return back()->with('error', __('messages.membership.errors.squad_already_pro'));
        }

        DB::transaction(function () use ($squad, $provider, $reference) {
            $squad->update([
                'plan_type' => Squad::PLAN_PRO,
                'paypal_subscription_id' => $provider === 'paypal' ? $reference : $squad->paypal_subscription_id,
                'stripe_customer_id' => $provider === 'stripe' ? $reference : $squad->stripe_customer_id,
                'pro_ends_at'=> $squad->hasActiveBillingCycle() ? $squad->pro_ends_at : now()->addMonth(),
            ]);
        });
        // Notificamos a los administradores sobre la nueva suscripción Pro del escuadrón
        Notification::send(
            User::admins()->get(),
            new AdminProSubscriptionNotification($squad->squad_name, 'squad', $reference, $squad->id)
        );

        return back()->with('success', __('messages.membership.success.squad_upgraded'));
    }
    /**
     * Revierte el perfil del Cliente al Plan Esencial limpiando las referencias de suscripción.
     */
    private function downgradeClientMembership(User $user): RedirectResponse
    {
        $client = $user->clientProfile;

        if (!$client || !$client->isPro()) {
            return back()->with('error', __('messages.membership.errors.client_already_essential'));
        }

        DB::transaction(function () use ($client) {
            $client->update([
                'plan_type' => Client::PLAN_ESENCIAL,
            ]);
        });

        return back()->with('success', __('messages.membership.success.client_downgraded'));
    }
    /**
     * Revierte el Squad al Plan Esencial validando que la acción sea ejecutada por su líder.
     */
    private function downgradeSquadMembership(User $user): RedirectResponse
    {
        $squad = Squad::where('leader_user_id', $user->id)->first();

        if (!$squad) {
            return back()->withErrors([
                'error' => __('messages.membership.errors.only_leader_can_downgrade'),
            ]);
        }

        if (!$squad->isPro()) {
            return back()->with('error', __('messages.membership.errors.squad_already_essential'));
        }

        DB::transaction(function () use ($squad) {
            $squad->update([
                'plan_type' => Squad::PLAN_ESENCIAL,
            ]);
        });

        return back()->with('success', __('messages.membership.success.squad_downgraded'));
    }

    /**
     * Evalúa si el usuario cumple las condiciones para desplegar el componente
     * ProUpgradeModal según su rol, plan actual y la función solicitada.
     */
    public static function evaluateProUpgradeConditions(User $user, ?string $feature = null): array
    {
        $roleName = $user->role?->name;

        // Catálogo de etiquetas listas para pasar directo a ProUpgradeModal.vue (prop featureName)
        $featureLabels = [
            'squad_portfolio'        => 'proyectos ilimitados en el portafolio',
            'technical_requirements' => 'requisitos técnicos detallados',
            'full_portfolio'         => 'el portafolio completo del squad',
            'realtime_chat'          => 'el chat directo en tiempo real',
            'full_contract'          => 'el contrato completo',
        ];

        $featureName = $featureLabels[$feature] ?? 'esta función';

        // Los administradores no están sujetos a restricciones ni upsell
        if ($roleName === 'admin') {
            return [
                'is_pro'              => false,
                'allowed'             => true,
                'should_show_upgrade' => false,
                'can_upgrade'         => false,
                'feature_name'        => $featureName,
                'route_name'          => 'client.pricing',
                'reason'              => null,
                'meta'                => [],
            ];
        }

        // Evaluación para Cliente
        if ($roleName === 'client') {
            $client = $user->clientProfile;
            $isPro = (bool) $client?->isPro();

            return [
                'is_pro'              => $isPro,
                'allowed'             => $isPro,
                'should_show_upgrade' => !$isPro,
                'can_upgrade'         => $client !== null,
                'feature_name'        => $featureName,
                'route_name'          => 'client.pricing',
                'reason'              => $isPro ? null : 'requires_pro_plan',
                'meta'                => [
                    'entity_type' => 'client',
                    'plan_type'   => $client?->plan_type ?? Client::PLAN_ESENCIAL,
                ],
            ];
        }

        // Evaluación para Desarrollador / Squad
        $squad = Squad::where('leader_user_id', $user->id)->first()
            ?? $user->squads()->first();
        $isLeader = $squad !== null && (int) $squad->leader_user_id === (int) $user->id;
        $isPro = (bool) $squad?->isPro();
        $portfolioCount = $squad ? $squad->portfolioProjects()->count() : 0;

        // Regla específica del portafolio: Plan Esencial permite 1 proyecto; a partir del segundo exige Pro
        if ($feature === 'squad_portfolio') {
            $allowed = $isPro || $portfolioCount < 1;

            return [
                'is_pro'  => $isPro,
                'allowed'  => $allowed,
                'should_show_upgrade' => !$allowed,
                'can_upgrade' => $isLeader,
                'feature_name'  => $featureName,
                'route_name'  => 'client.pricing',
                'reason'     => $allowed ? null : 'portfolio_limit_reached',
                'meta'    => [
                    'entity_type'  => 'squad',
                    'plan_type'  => $squad?->plan_type ?? Squad::PLAN_ESENCIAL,
                    'portfolio_count' => $portfolioCount,
                    'portfolio_limit' => $isPro ? null : 1,
                ],
            ];
        }

        return [
            'is_pro'  => $isPro,
            'allowed'  => $isPro,
            'should_show_upgrade' => !$isPro,
            'can_upgrade' => $isLeader,
            'feature_name' => $featureName,
            'route_name'   => 'client.pricing',
            'reason'   => $isPro ? null : 'requires_pro_plan',
            'meta'  => [
                'entity_type' => 'squad',
                'plan_type'   => $squad?->plan_type ?? Squad::PLAN_ESENCIAL,
            ],
        ];
    }

    /**
     * Endpoint JSON para consultar desde Vue/Axios si debe abrirse el ProUpgradeModal.
     * 
     */
    public function checkProUpgradeConditions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'feature' => ['nullable', 'string', 'max:60'],
        ]);

        return response()->json(
            self::evaluateProUpgradeConditions(
                $request->user(),
                $validated['feature'] ?? null
            )
        );
    }

}
