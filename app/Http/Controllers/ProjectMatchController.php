<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApproveNegotiationStepRequest;
use Illuminate\Http\Request;
use App\Models\ProjectMatch;
use App\Models\Project;
use App\Models\ProjectSplit;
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
use App\Services\NegotiationService;
use App\Http\Requests\StartNegotiationRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Exceptions\BusinessLogicException;
use Inertia\Inertia;

class ProjectMatchController extends Controller
{
   
    // Se usa el servicio para la lógica
    protected ProjectMatchService $matchService;
    protected NegotiationService $negotiationService; //Nuevo

    public function __construct(ProjectMatchService $matchService, NegotiationService $negotiationService){
        $this->matchService = $matchService;
        $this->negotiationService = $negotiationService;
    }
    
    //El cliente acepta la propuesta del squad
    public function accept(StartNegotiationRequest $request, ProjectMatch $match){

        if ($match->status !== ProjectMatch::STATUS_PENDING) {
            $this->persistNotificationOutcome($request, $match, 'accepted');
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));
        }

        try {
            $this->negotiationService->startNegotiation($match);
            $match->squad->leader->notify(new MatchAcceptedNotification($match->squad, $match->project, $match));

            $this->persistNotificationOutcome($request, $match, 'accepted');

            return redirect()->back()->with('success', __('messages.match.success.negotiation_started'));
        } catch (BusinessLogicException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->with('error', __('messages.match.errors.internal_error'));
        }
    }
        

    // El cliente rechaza la propuesta de un squad
    public function reject(Request $request, ProjectMatch $match){

        $match->loadMissing('project.client', 'squad.leader');

        if ($match->project->client_id !== ($request->user()->clientProfile->id ?? null)) {
            abort(403, __('messages.match.errors.unauthorized'));
        }

        if ($match->status !== ProjectMatch::STATUS_PENDING) {
            $this->persistNotificationOutcome($request, $match, 'rejected');
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));
        }

        try {
            $this->matchService->updateStatusAndNotify(
                $match,
                ProjectMatch::STATUS_REJECTED,
                $match->squad->leader,
                new MatchRejectedNotification($match->project)
            );

            $this->persistNotificationOutcome($request, $match, 'rejected');

            return redirect()->back()->with('success', __('messages.match.success.rejected'));
        } catch (BusinessLogicException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->with('error', __('messages.match.errors.internal_error'));
        }
    }

    private function persistNotificationOutcome(Request $request, ProjectMatch $match, string $outcome): void
    {
        $user = $request->user();

        // Si tenemos el ID directo enviado por Vue
        if ($notifId = $request->input('notification_id')) {
            $notification = $user->notifications()->where('id', $notifId)->first();
            if ($notification) {
                $data = $notification->data;
                $data['outcome'] = $outcome;
                
                $notification->forceFill([
                    'data' => $data,
                    'read_at' => $notification->read_at ?? now(),
                ])->save();
                return;
            }
        }

        // Respaldo en caso de que no venga el notification_id
        foreach ($user->unreadNotifications as $notification) {
            if (($notification->data['payload']['match_id'] ?? null) == $match->id) {
                $data = $notification->data;
                $data['outcome'] = $outcome;

                $notification->forceFill([
                    'data' => $data,
                    'read_at' => now(),
                ])->save();
            }
        }
    }
    
    // El Cliente invita directamente a un Squad
    public function inviteSquad(InviteSquadRequest $request, Project $project)
    {

        // Validación de propiedad
        if ($project->client_id !== ($request->user()->clientProfile->id ?? null)) {
            abort(403, __('messages.match.errors.unauthorized'));
        }
        
        // Recuperamos el Squad validado por el Request
        $squad = Squad::findOrFail($request->squad_id);

        // Buscamos si ya existe una relación previa entre este squad y el proyecto
        $existingMatch = ProjectMatch::where('squad_id', $squad->id)
            ->where('project_id', $project->id)
            ->first();

        if ($existingMatch) {
            // Caso 1: El squad ya se postuló primero
            if ($existingMatch->status === ProjectMatch::STATUS_PENDING) {
                return redirect()->back()->with('error', __('messages.match.errors.proposal_already_sent_by_squad'));
            }

            // Caso 2: Ya le habías mandado invitación antes
            if ($existingMatch->status === ProjectMatch::STATUS_INVITED_BY_CLIENT) {
                return redirect()->back()->with('error', __('messages.match.errors.invitation_already_sent'));
            }

            // Caso 3: Ya están trabajando o negociando
            return redirect()->back()->with('error', __('messages.match.errors.already_linked'));
        }

        // Delegamos la creación del match al servicio
        try {
            
            $this->matchService->createMatchAndNotify(
                ['squad_id' => $squad->id,
                'project_id' => $project->id,
                'is_liked' => true,
                'status' => ProjectMatch::STATUS_INVITED_BY_CLIENT],
                $squad->leader,
                function(ProjectMatch $match) use ($project) {
                    return new SquadInvitedByClientNotification($project, $match);
                }
            );

            return redirect()->back()->with('success', __('messages.match.success.invited'));
        } catch (BusinessLogicException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->with('error', __('messages.match.errors.internal_error'));
        }
    }

    // El líder del squad aplica a un proyecto
    public function apply(Request $request, Project $project)
    {
        $user = $request->user();
        $squad = $user->ledSquad;

        if (!$squad) {
            if (!$user->kyc_verified && $user->kyc_status !== 'verified') {
                return redirect()->back()->with('error', 'Debes completar tu verificación KYC antes de postular a un proyecto.');
            }

            $squad = \App\Models\Squad::create([
                'leader_user_id' => $user->id,
                'squad_name'     => $user->name . ' (Independiente)',
                'specialty'      => $user->developer?->specialty ?? 'Full Stack Development',
                'max_capacity'   => 100,
                'plan_type'      => \App\Models\Squad::PLAN_ESENCIAL,
            ]);

            $squad->members()->syncWithoutDetaching([$user->id => ['accepted' => true]]);
            $squad->wallet()->firstOrCreate([], ['balance_held' => 0, 'balance_available' => 0]);
        }

        // Comparamos los puntos disponibles del squad contra el peso del proyecto
        if ($squad->available_capacity < $project->complexity_score) {
            return redirect()->back()->with('error', __('messages.match.errors.insufficient_capacity', [
                'required' => $project->complexity_score,
                'available' => $squad->available_capacity,
            ]));
        }

        // Evitamos que un squad aplique dos veces al mismo proyecto
        if (ProjectMatch::where('squad_id', $squad->id)
            ->where('project_id', $project->id)
            ->whereIn('status', [
                ProjectMatch::STATUS_PENDING,
                ProjectMatch::STATUS_INVITED_BY_CLIENT,
                ProjectMatch::STATUS_IN_NEGOTIATION
            ])
            ->exists()) {
            return redirect()->back()->with('error', __('messages.match.errors.already_applied'));
        }

        try {
            // Centralizamos la operación en el servicio para mantener el controlador libre de lógica transaccional.
            $this->matchService->createMatchAndNotify(
                ['squad_id' => $squad->id,
                'project_id' => $project->id,
                'is_liked' => true,
                'status' => ProjectMatch::STATUS_PENDING],
                $project->client?->user,
                function(ProjectMatch $match) use ($project, $squad) {
                    return new ProjectApplicationNotification($project, $squad, $match);
                }
            );

            return redirect()->back()->with('success', __('messages.match.success.applied'));
        } catch (BusinessLogicException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->with('error', __('messages.match.errors.internal_error'));
        }
    }


    // El Líder del Squad acepta la invitación privada del Cliente
    public function acceptInvitation(ProcessInvitationRequest $request, ProjectMatch $match)
    {
        //Validación del estado inicial usando las constantes
        if ($match->status !== ProjectMatch::STATUS_INVITED_BY_CLIENT) {
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));
        }

        $match->loadMissing('project.client');

        try {
            // Se activan las 24hrs de espera
            $this->negotiationService->startNegotiation($match);

            // Notificamos al Cliente
            $match->project->client?->user->notify(new MatchAcceptedBySquadNotification($match->squad, $match->project));

            // Redirigimos al chat
            return redirect()->route('chat.view', $match->id)
            ->with('success', __('messages.match.success.negotiation_started'));
        } catch (BusinessLogicException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->with('error', __('messages.match.errors.internal_error'));
        }
    }

    // El Líder del Squad rechaza la invitación del Cliente
    public function rejectInvitation(ProcessInvitationRequest $request, ProjectMatch $match)
    {
        if ($match->status !== ProjectMatch::STATUS_INVITED_BY_CLIENT) {
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));
        }

        $match->loadMissing('project.client');

        try {
            // Actualiza el estado del match y notifica al cliente
            $this->matchService->updateStatusAndNotify(
                $match,
                ProjectMatch::STATUS_REJECTED_BY_SQUAD,
                $match->project->client?->user,
                new MatchRejectedBySquadNotification($match->squad, $match->project)
            );

            return redirect()->back()->with('success', __('messages.match.success.rejected'));
        } catch (BusinessLogicException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->with('error', __('messages.match.errors.internal_error'));
        }
    }


    // Propone o actualiza el precio y los días de entrega en la sala de negociación
    public function proposeTerms(Request $request, ProjectMatch $match)
    {
        abort_unless($match->isParticipant($request->user()), 403, __('messages.match.errors.unauthorized'));

        if ($match->status !== ProjectMatch::STATUS_IN_NEGOTIATION) {
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));
        }

        $validated = $request->validate([
            'proposed_price' => ['required', 'numeric', 'min:1'],
            'proposed_duration_days' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $this->negotiationService->proposeTerms($match, $validated);
            return redirect()->back()->with('success', 'Términos actualizados. Ambas partes deben firmar nuevamente.');
        } catch (BusinessLogicException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->with('error', __('messages.match.errors.internal_error'));
        }
    }

    //Registra la aprobación de una de las partes en el chat
    //Sella el contrato si los dos aceptan
    public function approveStep(ApproveNegotiationStepRequest $request, ProjectMatch $match)
    {
        //Verificación del estado
        if ($match->status !== ProjectMatch::STATUS_IN_NEGOTIATION){
            return redirect()->back()->with('error', __('messages.match.errors.already_processed'));
        }

        //Rol que ya se valido 
        $role = $request->input('validated_role');

        try {
            $this->negotiationService->approveStep($match, $role);
            return redirect()->back()->with('success', __('messages.negotiation.success.step_approved'));
        } catch (BusinessLogicException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->with('error', __('messages.match.errors.internal_error'));
        }
    }

    // Carga la interfaz visual de la Sala de Negociación
    public function viewChat(Request $request, ProjectMatch $match)
    {
        $user = $request->user();

        $match->loadMissing([
            'project.client.user',
            'squad.leader',
            'squad.members',
            'messages.sender',
        ]);

        $isSquadMember = $match->squad && $match->squad->members->contains('id', $user->id);

        abort_unless(
            $match->isParticipant($user) || $isSquadMember,
            403,
            __('messages.match.errors.unauthorized')
        );

        $client = $match->project->client;
        $isClientPro = $client && $client->isPro();
        $initialMilestone = $match->project->milestones()->orderBy('id')->first();
        

        return Inertia::render('Negotiation/Chat', [
            'match' => $match,
            'messages' => $match->messages,
            'splits' => ProjectSplit::where('project_id', $match->project_id)->get(),
            'members' => $match->squad->members,
            'isClient' => $match->isClient($user),
            'isSquadLeader' => $match->isSquadLeader($user),
            'isSquadMember' => $isSquadMember,
            'initialMilestoneId' => $initialMilestone?->id,
            'contractUrl' => asset("storage/contratos/match_{$match->id}_contrato.pdf"),
            'membershipCapabilities' => [
                'is_client_pro' => $isClientPro,
                'can_use_realtime_chat' => $isClientPro,
                'contract_access' => $isClientPro ? 'full' : 'preamble_only',
                'can_use_escrow' => true, // Habilitado para que cualquier cliente pague el anticipo del 50%[cite: 15]
            ],
        ]);
    }

        public function downloadContract(ProjectMatch $match, NegotiationService $negotiationService)
{
    $user = auth()->user();

    $match->loadMissing('project.client');

    // Verificar que el usuario sea el cliente dueño del proyecto o miembro del squad
    $isClient = $match->project && $match->project->client && $match->project->client->user_id === $user->id;
    $isSquadMember = $match->squad && $match->squad->members()->where('users.id', $user->id)->exists();

    if (!$isClient && !$isSquadMember && $user->role?->name !== 'admin') {
        abort(403, 'No tienes permiso para ver este contrato.');
    }

    // Regla Freemium: El contrato completo requiere que el cliente del proyecto sea Pro
    $isClientPro = (bool) ($match->project?->client?->isPro() ?? false);

    if (!$isClientPro && $user->role?->name !== 'admin') {
        return back()->with('upgrade_required', 'el contrato completo');
    }

    $filePath = "contratos/match_{$match->id}_contrato.pdf";

    // Si el PDF no existe todavía en el servidor, lo genera al vuelo
    if (!Storage::disk('public')->exists($filePath)) {
        $negotiationService->generateHybridContract($match);
    }

    return Storage::disk('public')->response($filePath);
}

}
