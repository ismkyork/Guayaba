<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectMatch;
use App\Models\Project;
use App\Models\Squad;
use App\Http\Requests\InviteSquadRequest;
use App\Http\Requests\ProcessInvitationRequest;
use App\Notifications\ProjectApplicationNotification;
use App\Notifications\MatchAcceptedNotification;
use App\Notifications\MatchRejectedNotification;
use App\Notifications\SquadInvitedByClientNotification;
use App\Notifications\MatchAcceptedBySquadNotification;
use App\Notifications\MatchRejectedBySquadNotification;
use App\Services\ProjectMatchService;

class ProjectMatchController extends Controller
{
   
    // Servicio encargado de centralizar la lógica de creación y actualización de matches.
    
    protected ProjectMatchService $matchService;

    public function __construct(ProjectMatchService $matchService){
        $this->matchService = $matchService;
    }
    
    //El cliente acepta la propuesta del squad
    public function accept(Request $request, ProjectMatch $match){
        //Relación del proyecto
        $match->loadMissing('project.client', 'squad.leader');
        
        // Validamos que el usuario autenticado sea el dueño del proyecto
        if ($match->project->client_id !== ($request->user()->clientProfile->id ?? null))
            abort(403, __('messages.match.errors.unauthorized'));
        
        // Verificamos que la solicitud siga pendiente
        if ($match->status !== 'pending')
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));

        // Delegamos la transacción y la notificación al servicio
        $success = $this->matchService->updateStatusAndNotify(
            $match, 
            'accepted_by_client', 
            $match->squad->leader, 
            new MatchAcceptedNotification($match->project, $match->squad)
        );

        return $success
            ? redirect()->back()->with('success', __('messages.match.success.accepted'))
            : redirect()->back()->with('error', __('messages.match.errors.internal_error'));
    }

    // El cliente rechaza la propuesta de un squad
    public function reject(Request $request, ProjectMatch $match){

        $match->loadMissing('project.client', 'squad.leader');

        if ($match->project->client_id !== ($request->user()->clientProfile->id ?? null))
            abort(403, __('messages.match.errors.unauthorized'));
        

        if ($match->status !== 'pending') 
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));
        
        // Delegamos el rechazo al servicio
        $success = $this->matchService->updateStatusAndNotify(
            $match, 
            'rejected', 
            $match->squad->leader, 
            new MatchRejectedNotification($match->project)
        );
        return $success 
            ? redirect()->back()->with('success', __('messages.match.success.rejected'))
            : redirect()->back()->with('error', __('messages.match.errors.internal_error'));
    
    }

    // El Cliente invita directamente a un Squad
    public function inviteSquad(InviteSquadRequest $request, Project $project)
    {

        // Validación de propiedad
        if ($project->client_id !== ($request->user()->clientProfile->id ?? null))
            abort(403, __('messages.match.errors.unauthorized'));
        

        // Recuperamos el Squad validado por el Request
        $squad = Squad::findOrFail($request->squad_id);

        // Prevenimos invitaciones duplicadas al mismo squad
        if (ProjectMatch::where('squad_id', $squad->id)
            ->where('project_id', $project->id)
            ->exists()) {
                return redirect()->back()->with('error', __('messages.match.errors.already_applied')); 
            }

        // Delegamos la creación del match al servicio
        $success = $this->matchService->createMatchAndNotify(
            ['squad_id' => $squad->id, 'project_id' => $project->id, 'is_interested' => 1, 'status' => 'invited_by_client'],
            $squad->leader,
            new SquadInvitedByClientNotification($project)
        );

        return $success 
            ? redirect()->back()->with('success', __('messages.match.success.invited'))
            : redirect()->back()->with('error', __('messages.match.errors.internal_error'));

    }
    // El líder del squad aplica a un proyecto
    public function apply(Request $request, Project $project){

        $squad = $request->user()->ledSquad;

        if (!$squad){
            abort(403, __('messages.match.errors.not_a_leader'));
        }
        // Evitamos que un squad aplique dos veces al mismo proyecto
        if (ProjectMatch::where('squad_id', $squad->id)
            ->where('project_id', $project->id)
            ->exists()) {
            return redirect()->back()->with('error', __('messages.match.errors.already_applied'));
        }

        // Centralizamos la operación en el servicio para mantener el controlador libre de lógica transaccional.
        $success = $this->matchService->createMatchAndNotify(
            ['squad_id' => $squad->id, 'project_id' => $project->id, 'is_interested' => 1, 'status' => 'pending'],
            $project->client?->user,
            new ProjectApplicationNotification($project, $squad)
        );

        return $success 
            ? redirect()->back()->with('success', __('messages.match.success.applied'))
            : redirect()->back()->with('error', __('messages.match.errors.internal_error'));
    }  
    

    // El Líder del Squad acepta la invitación privada del Cliente
    public function acceptInvitation(ProcessInvitationRequest $request, ProjectMatch $match)
    {
        // La autorización ya pasó en el Request
        if ($match->status !== 'invited_by_client') {
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));
        }

        $match->loadMissing('project.client');

        //Actualiza el estado del match y notifica al cliente
        $success = $this->matchService->updateStatusAndNotify(
            $match, 
            'accepted_by_squad', 
            $match->project->client?->user, 
            new MatchAcceptedBySquadNotification($match->squad, $match->project)
        );

        return $success 
            ? redirect()->back()->with('success', __('messages.match.success.accepted'))
            : redirect()->back()->with('error', __('messages.match.errors.internal_error'));
    }

    // El Líder del Squad rechaza la invitación del Cliente
    public function rejectInvitation(ProcessInvitationRequest $request, ProjectMatch $match)
    {
        if ($match->status !== 'invited_by_client') {
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));
        }

        $match->loadMissing('project.client');

        // Actualiza el estado del match y notifica al cliente
        $success = $this->matchService->updateStatusAndNotify(
            $match, 
            'rejected_by_squad', 
            $match->project->client?->user, 
            new MatchRejectedBySquadNotification($match->squad, $match->project)
        );

        return $success 
            ? redirect()->back()->with('success', __('messages.match.success.rejected'))
            : redirect()->back()->with('error', __('messages.match.errors.internal_error'));
    
    }

}
