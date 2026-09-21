<?php

namespace App\Actions;

use App\Models\ProjectMatch;
use App\Notifications\MatchRejectedNotification;

class RejectOrphanMatchesAction
{
    /**
     * Rejects all other matches for a project when one is accepted,
     * and notifies the leaders of the rejected squads.
     */
    public function execute(ProjectMatch $acceptedMatch): void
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
                $otherMatch->squad->leader->notify(new MatchRejectedNotification($otherMatch->project));
            }
        }
    }
}
