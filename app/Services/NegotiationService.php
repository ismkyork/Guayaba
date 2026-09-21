<?php

namespace App\Services;

use App\Models\ProjectMatch;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Milestone;
use InvalidArgumentException;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class NegotiationService    
{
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
            
            // Si el líder intenta aprobar, verificamos los porcentajes
            if ($role === 'squad') {
                $project = $match->project;
                
                // 1. Verificamos que se hayan creado los splits (que sumen 100)
                $sumaSplits = ProjectSplit::where('project_id', $project->id)->sum('percentage');
                
                if (round($sumaSplits) != 100) {
                    throw new \Exception("Debes asignar y distribuir el 100% del pago entre tu equipo antes de firmar el contrato.");
                }

                // 2. Verificamos que nadie tenga estado 'pending' o 'rejected'
                $unconfirmedCount = ProjectSplit::where('project_id', $project->id)
                                                ->where('status', '!=', 'accepted')
                                                ->count();
                
                if ($unconfirmedCount > 0) {
                    throw new \Exception("Aún hay miembros del squad que no han aceptado su porcentaje de pago.");
                }
            }

            // Aceptación del rol (client o squad líder)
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

                // ✨ NUEVO: Generamos el PDF del contrato híbrido automáticamente
                $this->generateHybridContract($match);

                Log::info("Contrato cerrado. Proyecto ID: {$match->project_id}. Competencia rechazada y Contrato PDF generado.");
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

    /**
     * ✨ NUEVO: Método privado para compilar y guardar el PDF
     */
    private function generateHybridContract(ProjectMatch $match): void
    {
        Carbon::setLocale('es');
        $fechaActual = Carbon::now()->translatedFormat('d \d\e F \d\e Y');

        // Mapeo de los datos del contrato híbrido usando las variables de la negociación
        $data = [
            'CLIENT_NAME' => $match->project->client->user->name . ' ' . $match->project->client->user->last_name,
            'CLIENT_NATIONALITY' => $match->project->client->nationality ?? 'Venezolana',
            'CLIENT_ADDRESS' => $match->project->client->address ?? 'Domicilio no especificado',
            'CLIENT_ID_DOC' => $match->project->client->id_document ?? 'No especificado',
            
            'SQUAD_NAME' => $match->squad->name,
            'SQUAD_LEADER_NAME' => $match->squad->leader->name . ' ' . $match->squad->leader->last_name,
            'SQUAD_LEADER_NATIONALITY' => $match->squad->leader->nationality ?? 'Venezolana',
            'SQUAD_LEADER_ADDRESS' => $match->squad->leader->address ?? 'Domicilio no especificado',
            'SQUAD_LEADER_ID_DOC' => $match->squad->leader->id_document ?? 'No especificado',
            
            'PROJECT_TITLE' => $match->project->title,
            'PROJECT_SCOPE_MARKDOWN' => $match->project->detailed_requirements,
            
            // Aquí usamos los términos reales que fueron propuestos y aceptados en tu lógica
            'AGREED_AMOUNT' => $match->proposed_price, 
            'AGREED_DEADLINE' => Carbon::now()->addDays($match->proposed_duration_days)->format('d/m/Y'),
            
            'AI_PROJECT_IP_CLAUSE' => 'Todo código fuente, diseño, arquitectura, base de datos y modelo de negocio derivados exclusivamente de la ejecución de este proyecto, pertenecerán de forma absoluta y permanente a EL CLIENTE.',
            'CURRENT_DATE' => $fechaActual,
        ];

        // Generamos el documento utilizando la vista Blade
        $pdf = Pdf::loadView('pdf.hybrid_contract', $data);

        // Definimos la ruta y lo guardamos en el disco 'public' (storage/app/public/contratos)
        $fileName = 'contratos/match_' . $match->id . '_contrato.pdf';
        Storage::disk('public')->put($fileName, $pdf->output());

        // Opcional: Actualizamos el match con la ruta del archivo para facilitar la descarga desde el frontend
        // $match->update(['contract_file_path' => $fileName]);
    }
}
