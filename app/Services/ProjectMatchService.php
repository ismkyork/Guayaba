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
            ProjectMatch::create($data);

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
}