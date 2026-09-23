<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectMatch;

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
            'status' => 'locked' // Queda bloqueado hasta que se pague el anticipo
        ]);

        return redirect()->back()->with('success', __('messages.milestones.success.created'));
    }
}
