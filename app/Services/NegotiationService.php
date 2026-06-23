<?php

namespace App\Services;
use App\Models\ProjectMatch;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Milestone;
use InvalidArgumentException;

class NegotiationService    
{
    
    
    /**
     * Congela el proyecto e inicia el reloj.
     */
    public function startNegotiation(ProjectMatch $match): bool
    {
        return DB::transaction(function () use ($match) {
            $match->update([
                'status' => ProjectMatch::STATUS_IN_NEGOTIATION,
                'client_accepted' => false,
                'squad_accepted' => false,
                'negotiation_started_at' => now(), //Marca de tiempo
            ]);

            //Se bloquea el proyecto para que no reciba más postulaciones
            $match->project->update([
                'status' => Project::STATUS_MATCHED
            ]);

            Log::info("Negociación iniciada. Proyecto ID: {$match->project_id} | Squad ID: {$match->squad_id}");
            return true;
        });
    }
    // Cambiar precio y tiempo
    public function proposeTerms(ProjectMatch $match, array $data): bool
    {
        return DB::transaction(function () use ($match, $data) {
            $match->update([
                'proposed_price' => $data['proposed_price'],
                'proposed_duration_days' => $data['proposed_duration_days'],
                'client_accepted' => false,
                'squad_accepted' => false,  
                'status' => ProjectMatch::STATUS_IN_NEGOTIATION
            ]);

            Log::info("Nuevos términos propuestos. Match ID: {$match->id} | Precio: {$data['proposed_price']}");
            return true;
        });
    }

    
    /**
     * Sistema de aceptación del negocio
     */
    public function approveStep(ProjectMatch $match, string $role): bool
    {
        // Si el rol es inválido se aborta la ejecución
        if (!in_array($role, ['client', 'squad'])) {
            throw new InvalidArgumentException(__('messages.negotiation.errors.invalid_role'));
        }
        // No se puede firmar un contrato en blanco
        if (!$match->proposed_price || !$match->proposed_duration_days) {
            throw new \Exception(__('messages.negotiation.errors.missing_terms'));
        }

        return DB::transaction(function () use ($match, $role) {
            
        //Si es el líder verifica que todos los miebros aceptaron
        if ($role === 'squad') {
            
            $unconfirmedCount = $match->squad->members()->wherePivot('accepted', false)->count();
            
            if ($unconfirmedCount > 0) {
                throw new \Exception("Aún hay miembros que no han aceptado los términos.");
            }
        }

        // Aceptación del rol (client o squad líder)
        $column = "{$role}_accepted";
        $match->$column = true;
        $match->save();

            // Si ambos aceptan se aprueba el contrato
            if ($match->client_accepted && $match->squad_accepted) {
                
                $match->update(['status' => ProjectMatch::STATUS_CONTRACT_SIGNED]);

                // Rechazo de los demás proyectos
                $match->project->matches()
                    ->where('id', '!=', $match->id)
                    ->update(['status' => ProjectMatch::STATUS_AUTO_REJECTED]);

                //Automatización del 50% 
                $contractTotal = $match->proposed_price;
                $initialDeposit = $contractTotal / 2;

                // Anticipo obligatorio para iniciar con el proyecto 
                Milestone::create([
                    'project_id' => $match->project_id,
                    'title'      => __('messages.negotiation.milestones.initial_deposit_title'), // "Anticipo Inicial (50%)"
                    'amount'     => $initialDeposit,
                    'status'     => 'pending' // Esperando pago en PayPal para iniciar el reloj
                ]);

                Log::info("Contrato cerrado. Proyecto ID: {$match->project_id}. Competencia rechazada.");
            }

            return true;
        });
    }

    /**
     * El descarte automático
     */
    public function abortNegotiation(ProjectMatch $match): bool
    {
        return DB::transaction(function () use ($match) {
            
            $match->update(['status' => ProjectMatch::STATUS_FAILED_NEGOTIATION]);
            //Se abre el proyecto para recibir postulaciones nuevamente
            $match->project->update(['status' => Project::STATUS_OPEN]);

            if ($match->squad) {
                // Se calcula un nuevo porcentaje, restandose 15 puntos y asegurando que no baje de 0 
                $newScore = max(0, $match->squad->reputation_score - 15);

                //Se actualiza el escuadrón con el nuevo puntaje
                $match->squad->update(['reputation_score' => $newScore]);

            }

            Log::warning("Negociación abortada. Proyecto ID: {$match->project_id} reabierto. Squad penalizado.");
            return true;
        });
    }
}