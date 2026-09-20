<?php

namespace App\Services;
use App\Models\ProjectMatch;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Milestone;
use InvalidArgumentException;
use App\Exceptions\BusinessLogicException;
use App\Actions\RejectOrphanMatchesAction;

class NegotiationService    
{
    protected RejectOrphanMatchesAction $rejectOrphanMatchesAction;

    public function __construct(RejectOrphanMatchesAction $rejectOrphanMatchesAction)
    {
        $this->rejectOrphanMatchesAction = $rejectOrphanMatchesAction;
    }
    
    /**
     * Congela el proyecto e inicia el reloj.
     */
    public function startNegotiation(ProjectMatch $match): void
    {
        DB::transaction(function () use ($match) {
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
        });
    }
    // Cambiar precio y tiempo
    public function proposeTerms(ProjectMatch $match, array $data): void
    {
        DB::transaction(function () use ($match, $data) {
            $match->update([
                'proposed_price' => $data['proposed_price'],
                'proposed_duration_days' => $data['proposed_duration_days'],
                'client_accepted' => false,
                'squad_accepted' => false,  
                'status' => ProjectMatch::STATUS_IN_NEGOTIATION
            ]);

            Log::info("Nuevos términos propuestos. Match ID: {$match->id} | Precio: {$data['proposed_price']}");
        });
    }

    
    /**
     * Sistema de aceptación del negocio
     */
    public function approveStep(ProjectMatch $match, string $role): void
    {
        // Si el rol es inválido se aborta la ejecución
        if (!in_array($role, ['client', 'squad'])) {
            throw new BusinessLogicException(__('messages.negotiation.errors.invalid_role'));
        }
        // No se puede firmar un contrato en blanco
        if (!$match->proposed_price || !$match->proposed_duration_days) {
            throw new BusinessLogicException(__('messages.negotiation.errors.missing_terms'));
        }

        DB::transaction(function () use ($match, $role) {
            
            // Asignación dinámica para no escribir métodos separados de aprobación
            $column = "{$role}_accepted";
            $match->$column = true;
            $match->save();

            // Si ambos aceptan se aprueba el contrato
            if ($match->client_accepted && $match->squad_accepted) {
                
                // Bloqueo pesimista del Squad antes de firmar el contrato para evitar sobrecapacidad
                $squad = $match->squad()->lockForUpdate()->first();
                $project = $match->project;

                $complexityScore = $project->complexity_score ?? 0;

                if ($squad && $squad->available_capacity < $complexityScore) {
                    throw new BusinessLogicException(__('messages.match.errors.insufficient_capacity'));
                }

                // El cambio de estado muta la base y triggers la logica calculada en el Squad
                $match->update(['status' => ProjectMatch::STATUS_CONTRACT_SIGNED]);

                // Rechazo de los demás proyectos via servicio centralizado (desacoplado)
                $this->rejectOrphanMatchesAction->execute($match);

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
        });
    }

    /**
     * El descarte automático
     */
    public function abortNegotiation(ProjectMatch $match): void
    {
        DB::transaction(function () use ($match) {
            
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
        });
    }
}
