<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectMatch;
use App\Models\Milestone;
use App\Models\ProjectSplit;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;


class MilestoneController extends Controller
{
    /**
     * Registra un objetivo dinámico para el proyecto.
     */
    public function store(Request $request, Project $project)
    {
        // Validación de los datos de entrada
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1'
        ]);

        // Verificar que exista un contrato firmado para este proyecto
        $contract = $project->matches()->where('status', ProjectMatch::STATUS_CONTRACT_SIGNED)->first();
        
        if (!$contract) {
            abort(400, __('messages.milestones.errors.no_active_contract'));
        }

        // Monto total acordado en el contrato
        $totalContractPrice = (float) $contract->proposed_price;

        // Suma de todos los hitos ya registrados (incluyendo anticipo si ya existe)
        $allocatedFunds = (float) $project->milestones()->sum('amount');

        // Fondos reales disponibles para nuevos hitos
        $availableFunds = $totalContractPrice - $allocatedFunds;

        // Evitar sobregiros (con redondeo a 2 decimales para evitar problemas de precisión flotante)
        if (round($validated['amount'], 2) > round($availableFunds, 2)) {
            return redirect()->back()->with('error', __('messages.milestones.errors.limit_exceeded', [
                'available' => number_format(max(0, $availableFunds), 2)
            ]));
        }

        //  Guardar el Hito bloqueado
        $project->milestones()->create([
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'status' => 'pending' // Queda bloqueado hasta que se pague el anticipo
        ]);

        return redirect()->back()->with('success', __('messages.milestones.success.created'));
    }

    /**
     * El Squad envía el entregable del hito y lo pasa a revisión.
     */
    public function submit(Request $request, Milestone $milestone)
    {
        $validated = $request->validate([
            'delivery_url'   => 'nullable|url|max:500',
            'delivery_notes' => 'required|string|max:1000',
        ]);

        $project = $milestone->project;
        $contract = $project->matches()->where('status', ProjectMatch::STATUS_CONTRACT_SIGNED)->first();

        if (!$contract || $contract->squad?->leader_user_id !== $request->user()->id) {
            abort(403, 'Solo el líder del Squad asignado puede entregar este hito.');
        }

        if ($milestone->status !== Milestone::STATUS_FUNDED) {
            return redirect()->back()->with('error', 'El hito debe estar financiado (Escrow) antes de enviarse a revisión.');
        }

        $milestone->update([
            'status'      => Milestone::STATUS_IN_REVIEW,
            'description' => trim(($milestone->description ? $milestone->description . "\n\n" : '') .
                "Entrega: " . $validated['delivery_notes'] .
                (!empty($validated['delivery_url']) ? " ({$validated['delivery_url']})" : '')),
        ]);

        return redirect()->back()->with('success', 'Entregable enviado. El cliente ha sido notificado para aprobar y liberar fondos.');
    }

    /**
     * El Cliente aprueba el hito y dispersa los fondos retenidos hacia los miembros del Squad.
     */
    public function approve(Request $request, Milestone $milestone)
    {
        $project = $milestone->project;

        if ($project->client?->user_id !== $request->user()->id) {
            abort(403, 'Solo el cliente dueño del proyecto puede aprobar este hito.');
        }

        if (!in_array($milestone->status, [Milestone::STATUS_IN_REVIEW, Milestone::STATUS_FUNDED], true)) {
            return redirect()->back()->with('error', 'Este hito no está listo para aprobación.');
        }

        $contract = $project->matches()->where('status', ProjectMatch::STATUS_CONTRACT_SIGNED)->first();
        if (!$contract || !$contract->squad) {
            abort(400, 'No se encontró un contrato firmado con un Squad válido.');
        }

        DB::transaction(function () use ($milestone, $project, $contract) {
            $amount = (float) $milestone->amount;
            $squad = $contract->squad;

            // 1. Descontar del saldo retenido del Squad (si existe billetera con saldo)
            $squadWallet = $squad->wallet()->firstOrCreate(
                [],
                ['balance_held' => 0, 'balance_available' => 0]
            );

            if ((float) $squadWallet->balance_held >= $amount) {
                $squadWallet->decrement('balance_held', $amount);
            }

            // 2. Obtener repartos (ProjectSplit) aceptados; si no hay, 100% al líder
            $splits = ProjectSplit::where('project_id', $project->id)
                ->where('status', 'accepted')
                ->get();

            if ($splits->isEmpty()) {
                $leaderWallet = Wallet::firstOrCreate(
                    ['walletable_type' => \App\Models\User::class, 'walletable_id' => $squad->leader_user_id],
                    ['balance_held' => 0, 'balance_available' => 0]
                );
                $leaderWallet->increment('balance_available', $amount);
            } else {
                foreach ($splits as $split) {
                    $share = round($amount * ((float) $split->percentage / 100), 2);
                    if ($share <= 0) {
                        continue;
                    }

                    $memberWallet = Wallet::firstOrCreate(
                        ['walletable_type' => \App\Models\User::class, 'walletable_id' => $split->user_id],
                        ['balance_held' => 0, 'balance_available' => 0]
                    );
                    $memberWallet->increment('balance_available', $share);
                }
            }

            // 3. Marcar el hito como completado
            $milestone->update([
                'status' => Milestone::STATUS_COMPLETED,
            ]);
        });

        return redirect()->back()->with('success', 'Hito aprobado y fondos Escrow liberados a las billeteras del Squad.');
    }
}

