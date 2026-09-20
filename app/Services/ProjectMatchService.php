<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\ProjectMatch;

class ProjectMatchService
{
    /**
     * Procesa la actualización de estado de un match y envía la notificación correspondiente.
     *
     * @param ProjectMatch $match
     * @param string $status
     * @param mixed $notifiable Usuario o entidad a notificar
     * @param mixed $notification Instancia de la notificación
     * @return void
     * @throws \Exception
     */
    public function updateStatusAndNotify(ProjectMatch $match, string $status, $notifiable = null, $notification = null): void
    {
        DB::transaction(function () use ($match, $status, $notifiable, $notification) {
            $match->loadMissing('project', 'squad');

            // Persiste el nuevo estado del negocio en la base de datos
            $match->update(['status' => $status]);

            //Si se acepta el match
            if (in_array($status, ['accepted_by_client', 'accepted_by_squad', ProjectMatch::STATUS_CONTRACT_SIGNED])) {

                // Bloqueo pesimista del Squad
                $squad = $match->squad()->lockForUpdate()->first();
                $project = $match->project;

                $complexityScore = $project->complexity_score ?? 0;

                if ($squad && $squad->available_capacity < $complexityScore) {
                    throw new \Exception(__('messages.match.errors.insufficient_capacity'));
                }

                // Cambiar el estado del proyecto para no recibir más postulaciones y afectar capacity si es in_progress/matched
                // Nota: Asumimos que available_capacity calcula in_progress. Al firmar el contrato, NegotiationService podria poner in_progress o matched
                $match->project->update(['status' => 'matched']);

                $this->rejectOrphanedMatches($match);
            }

            // Emite la alerta de forma segura si hay un destinatario válido
            if ($notifiable && $notification) {
                $notifiable->notify($notification);
            }
        });
    }

    /**
     * Crea un nuevo match (aplicación o invitación) y envía la notificación.
     */
    public function createMatchAndNotify(array $data, $notifiable = null, $notification = null): void
    {
        DB::transaction(function () use ($data, $notifiable, $notification) {
            // Registra la nueva interacción
            $match = ProjectMatch::create($data);

            // Emite la alerta de forma segura si hay un destinatario válido
            if ($notifiable && $notification) {
                //Si es una función se pasa el match
                if (is_callable($notification)) {
                    $notifiable->notify($notification($match));
                } else {
                    // Si ya es un objeto de notificación normal, lo enviamos directo
                    $notifiable->notify($notification);
                }
            }
        });
    }

    /**
     * Centralized logic to auto-reject competing matches
     */
    public function rejectOrphanedMatches(ProjectMatch $acceptedMatch): void
    {
        $otherMatches = ProjectMatch::where('project_id', $acceptedMatch->project_id)
            ->where('id', '!=', $acceptedMatch->id) // Protegemos al squad aceptado
            ->whereIn('status', [
                ProjectMatch::STATUS_PENDING,
                ProjectMatch::STATUS_INVITED_BY_CLIENT,
                ProjectMatch::STATUS_IN_NEGOTIATION
            ])
            ->get();

        foreach ($otherMatches as $otherMatch) {
            $otherMatch->update(['status' => ProjectMatch::STATUS_AUTO_REJECTED]);
            // Notificar al lider del squad rechazado
            $otherMatch->loadMissing('squad.leader', 'project');
            if ($otherMatch->squad && $otherMatch->squad->leader) {
                $otherMatch->squad->leader->notify(new \App\Notifications\MatchRejectedNotification($otherMatch->project));
            }
        }
    }
}
