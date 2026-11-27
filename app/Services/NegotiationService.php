<?php

namespace App\Services;

use App\Actions\RejectOrphanMatchesAction;
use App\Exceptions\BusinessLogicException;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\ProjectMatch;
use App\Models\ProjectSplit;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class NegotiationService
{
    public function __construct(
        protected RejectOrphanMatchesAction $rejectOrphanMatchesAction
    ) {}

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
                'negotiation_started_at' => now(),
            ]);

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
        if (!in_array($role, ['client', 'squad'])) {
            throw new BusinessLogicException(__('messages.negotiation.errors.invalid_role'));
        }

        if (!$match->proposed_price || !$match->proposed_duration_days) {
            throw new BusinessLogicException(__('messages.negotiation.errors.missing_terms'));
        }

        DB::transaction(function () use ($match, $role) {
            if ($role === 'squad') {
                $project = $match->project;

                $sumaSplits = ProjectSplit::where('project_id', $project->id)->sum('percentage');

                if (round($sumaSplits) != 100) {
                    throw new \Exception("Debes asignar y distribuir el 100% del pago entre tu equipo antes de firmar el contrato.");
                }

                $unconfirmedCount = ProjectSplit::where('project_id', $project->id)
                    ->where('status', '!=', 'accepted')
                    ->count();

                if ($unconfirmedCount > 0) {
                    throw new \Exception("Aún hay miembros del squad que no han aceptado su porcentaje de pago.");
                }
            }

            $column = "{$role}_accepted";
            $match->$column = true;
            $match->save();

            if ($match->client_accepted && $match->squad_accepted) {
                $squad = $match->squad()->lockForUpdate()->first();
                $project = $match->project;

                $complexityScore = $project->complexity_score ?? 0;

                if ($squad && $squad->available_capacity < $complexityScore) {
                    throw new BusinessLogicException(__('messages.match.errors.insufficient_capacity'));
                }

                $match->update(['status' => ProjectMatch::STATUS_CONTRACT_SIGNED]);

                $this->rejectOrphanMatchesAction->execute($match);

                $contractTotal = $match->proposed_price;
                $initialDeposit = $contractTotal / 2;

                Milestone::create([
                    'project_id' => $match->project_id,
                    'title'      => __('messages.negotiation.milestones.initial_deposit_title'),
                    'amount'     => $initialDeposit,
                    'status'     => 'pending'
                ]);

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
            $match->project->update(['status' => Project::STATUS_OPEN]);

            if ($match->squad) {
                $newScore = max(0, $match->squad->reputation_score - 15);
                $match->squad->update(['reputation_score' => $newScore]);
            }

            Log::warning("Negociación abortada. Proyecto ID: {$match->project_id} reabierto. Squad penalizado.");
        });
    }

    /**
     * Método privado para compilar y guardar el PDF
     */
    private function generateHybridContract(ProjectMatch $match): void
    {
        $match->loadMissing([
            'project.client.user.kycProfile',
            'squad.leader.kycProfile',
        ]);

        Carbon::setLocale('es');
        $fechaActual = Carbon::now()->translatedFormat('d \d\e F \d\e Y');

        $leader = $match->squad->leader;
        $leaderKyc = $leader?->kycProfile;
        $clientProfile = $match->project->client;
        $clientKyc = $clientProfile?->user?->kycProfile;

        $formatKycAddress = static function ($kyc): ?string {
            if (!$kyc) {
                return null;
            }
            $addr = collect([$kyc->domicile, $kyc->city])->filter()->implode(', ');
            return $addr !== '' ? $addr : null;
        };

        $formatKycDocument = static function ($kyc): ?string {
            $num = trim((string) ($kyc?->document_number ?? ''));
            if ($num === '') {
                return null;
            }
            $type = strtoupper(trim((string) ($kyc?->document_type ?? '')));
            if (in_array($type, ['V', 'E', 'J', 'G', 'P'], true) && !str_starts_with(strtoupper($num), $type)) {
                return "{$type}-{$num}";
            }
            return $num;
        };

        $data = [
            'CLIENT_NAME' => trim(($clientProfile->user->name ?? '') . ' ' . ($clientProfile->user->last_name ?? '')),
            'CLIENT_NATIONALITY' => $clientProfile->nationality ?? 'Venezolana',
            'CLIENT_ADDRESS' => $clientProfile->address ?: ($formatKycAddress($clientKyc) ?? 'Domicilio no especificado'),
            'CLIENT_ID_DOC' => $clientProfile->id_document ?: ($formatKycDocument($clientKyc) ?? 'No especificado'),

            'SQUAD_NAME' => $match->squad->squad_name ?? $match->squad->name,
            'SQUAD_LEADER_NAME' => trim(($leader->name ?? '') . ' ' . ($leader->last_name ?? '')),
            'SQUAD_LEADER_NATIONALITY' => 'Venezolana',
            'SQUAD_LEADER_ADDRESS' => $formatKycAddress($leaderKyc) ?? 'Domicilio no especificado',
            'SQUAD_LEADER_ID_DOC' => $formatKycDocument($leaderKyc) ?? 'No especificado',

            'PROJECT_TITLE' => $match->project->title,
            'PROJECT_SCOPE_MARKDOWN' => $match->project->detailed_requirements ?: ($match->project->general_objective ?? 'Según alcance acordado en la plataforma.'),

            'AGREED_AMOUNT' => number_format((float) $match->proposed_price, 2),
            'AGREED_DEADLINE' => Carbon::now()->addDays($match->proposed_duration_days)->format('d/m/Y'),

            'AI_PROJECT_IP_CLAUSE' => 'Todo código fuente, diseño, arquitectura, base de datos y modelo de negocio derivados exclusivamente de la ejecución de este proyecto, pertenecerán de forma absoluta y permanente a EL CLIENTE.',
            'CURRENT_DATE' => $fechaActual,
        ];

        $pdf = Pdf::loadView('pdf.hybrid_contract', $data);

        $fileName = 'contratos/match_' . $match->id . '_contrato.pdf';
        Storage::disk('public')->put($fileName, $pdf->output());
    }
}