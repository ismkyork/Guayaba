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

        //  El límite es la mitad del precio acordado (el otro 50%)
        $maxAllowedAmount = $contract->proposed_price / 2; 

        // Calcular los fondos ya asignados 
        $allocatedFunds = $project->milestones()
            ->where('title', '!=', __('messages.negotiation.milestones.initial_deposit_title'))
            ->sum('amount');

        //  Evitar sobregiros
        if (($allocatedFunds + $validated['amount']) > $maxAllowedAmount) {
            return redirect()->back()->with('error', __('messages.milestones.errors.limit_exceeded', [
                'available' => ($maxAllowedAmount - $allocatedFunds)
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
