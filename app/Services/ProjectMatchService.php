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
     * @return bool
     */
    public function updateStatusAndNotify(ProjectMatch $match, string $status, $notifiable = null, $notification = null): bool
    {
        DB::beginTransaction();
        try {
            // Persiste el nuevo estado del negocio en la base de datos
            $match->update(['status' => $status]);

            //Si se crea el match
            if (in_array($status, ['accepted_by_client', 'accepted_by_squad'])) {

                //Cambia el estado del proyecto para no recibir más postulaciones
                $match->project->update(['status' => 'matched']);

                //Rechazar automáticamente a los otros squads
                ProjectMatch::where('project_id', $match->project_id)
                ->where('id', '!=', $match->id) // Protegemos al squad aceptado
                ->whereIn('status', ['pending', 'invited_by_client']) // Apuntamos a los que estaban en espera
                ->update(['status' => 'auto_rejected']);
            }

            // Emite la alerta de forma segura si hay un destinatario válido
            if ($notifiable && $notification) {
                $notifiable->notify($notification);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return false;
        }
    }

    /**
     * Crea un nuevo match (aplicación o invitación) y envía la notificación.
     */
    public function createMatchAndNotify(array $data, $notifiable = null, $notification = null): bool
    {
        DB::beginTransaction();
        try {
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

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return false;
        }
    }
}