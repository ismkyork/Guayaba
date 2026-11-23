<?php

namespace App\Policies;

use App\Models\Milestone;
use App\Models\User;

class MilestonePolicy
{
   /**
     * Determina si el usuario autenticado es el cliente propietario del hito para gestionarlo o pagarlo.
     */
    public function pay(User $user, Milestone $milestone): bool
    {
        $clientProfileId = $user->clientProfile?->id;

        if ($clientProfileId === null) {
            return false;
        }

        // Carga el proyecto solo si no estaba cargado previamente (evita consultas extra)
        $milestone->loadMissing('project');

        return $milestone->project?->client_id === $clientProfileId;
    }
}