<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Squad;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class MembershipController extends Controller
{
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
            ]);
        });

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
            ]);
        });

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
                'paypal_subscription_id' => null,
                'stripe_customer_id' => null,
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
                'paypal_subscription_id' => null,
                'stripe_customer_id' => null,
            ]);
        });

        return back()->with('success', __('messages.membership.success.squad_downgraded'));
    }

}
