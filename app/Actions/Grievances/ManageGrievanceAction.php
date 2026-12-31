<?php

namespace App\Actions\Grievances;

use App\Enums\GrievanceStatus;
use App\Models\Grievance;
use App\Models\GrievanceAssignment;
use App\Models\GrievanceEscalation;
use App\Models\GrievanceEvent;
use App\Models\GrievanceMessage;
use App\Models\Mda;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\Grm\SlaCalculator;
use Illuminate\Support\Facades\DB;

class ManageGrievanceAction
{
    public function __construct(
        private SlaCalculator $slaCalculator,
        private AuditLogger $audit
    ) {}

    /**
     * @param  array<int, int>  $supportingMdaIds
     */
    public function assignToMda(
        Grievance $grievance,
        int $leadMdaId,
        array $supportingMdaIds,
        ?int $officerId,
        ?string $reason,
        User $actor
    ): void {
        DB::transaction(function () use ($grievance, $leadMdaId, $supportingMdaIds, $officerId, $reason, $actor) {
            $fromStatus = $grievance->status->value;
            $leadMda = Mda::findOrFail($leadMdaId);

            // Mark previous active lead assignment as reassigned
            $grievance->assignments()
                ->where('role', 'lead')
                ->whereNull('reassigned_at')
                ->update(['reassigned_at' => now()]);

            GrievanceAssignment::create([
                'grievance_id' => $grievance->id,
                'mda_id' => $leadMda->id,
                'assigned_officer_id' => $officerId,
                'role' => 'lead',
                'assigned_by' => $actor->id,
                'assigned_at' => now(),
                'reason' => $reason,
            ]);

            $slaPolicy = $grievance->slaPolicy ?? $this->slaCalculator->resolvePolicy(
                $leadMda->id,
                $grievance->grievance_category_id,
                $grievance->related_service_id,
                $grievance->priority
            );

            $dueAt = $grievance->due_at;
            if (! $dueAt && $slaPolicy) {
                $dueAt = $this->slaCalculator->calculateDueDate($grievance->received_at, $slaPolicy);
            }

            $grievance->update([
                'lead_mda_id' => $leadMda->id,
                'assigned_officer_id' => $officerId,
                'sla_policy_id' => $slaPolicy?->id,
                'assigned_at' => $grievance->assigned_at ?? now(),
                'due_at' => $dueAt,
                'status' => GrievanceStatus::Assigned->value,
            ]);

            $syncData = [];
            foreach ($supportingMdaIds as $supId) {
                if ((int) $supId !== $leadMda->id) {
                    $syncData[(int) $supId] = ['added_by' => $actor->id, 'created_at' => now()];
                }
            }
            $grievance->supportingMdas()->sync($syncData);

            GrievanceEvent::create([
                'grievance_id' => $grievance->id,
                'actor_id' => $actor->id,
                'event_type' => 'assigned_to_mda',
                'from_status' => $fromStatus,
                'to_status' => GrievanceStatus::Assigned->value,
                'description' => "Assigned to lead MDA: {$leadMda->name}.".($reason ? " Note: {$reason}" : ''),
                'is_public' => true,
            ]);

            $this->audit->log('grievance.assigned', $grievance, ['status' => $fromStatus], [
                'lead_mda_id' => $leadMda->id,
                'supporting_mda_ids' => array_keys($syncData),
                'assigned_officer_id' => $officerId,
            ], $reason, $actor->id);
        });
    }

    public function acceptByMda(Grievance $grievance, User $actor): void
    {
        DB::transaction(function () use ($grievance, $actor) {
            $fromStatus = $grievance->status->value;

            $grievance->assignments()
                ->where('mda_id', $grievance->lead_mda_id)
                ->whereNull('reassigned_at')
                ->whereNull('accepted_at')
                ->update(['accepted_at' => now()]);

            $grievance->update(['status' => GrievanceStatus::AcceptedByMda->value]);

            GrievanceEvent::create([
                'grievance_id' => $grievance->id,
                'actor_id' => $actor->id,
                'event_type' => 'accepted_by_mda',
                'from_status' => $fromStatus,
                'to_status' => GrievanceStatus::AcceptedByMda->value,
                'description' => 'Case ownership accepted by the assigned MDA.',
                'is_public' => true,
            ]);

            $this->audit->log('grievance.accepted', $grievance, ['status' => $fromStatus], ['status' => GrievanceStatus::AcceptedByMda->value], null, $actor->id);
        });
    }

    public function returnToTriage(Grievance $grievance, string $reason, User $actor): void
    {
        DB::transaction(function () use ($grievance, $reason, $actor) {
            $fromStatus = $grievance->status->value;

            $grievance->assignments()
                ->whereNull('reassigned_at')
                ->update(['reassigned_at' => now(), 'reason' => $reason]);

            $grievance->update([
                'lead_mda_id' => null,
                'assigned_officer_id' => null,
                'status' => GrievanceStatus::UnderTriage->value,
            ]);

            GrievanceEvent::create([
                'grievance_id' => $grievance->id,
                'actor_id' => $actor->id,
                'event_type' => 'returned_to_triage',
                'from_status' => $fromStatus,
                'to_status' => GrievanceStatus::UnderTriage->value,
                'description' => 'Returned to Central GRM triage for reassignment.',
                'is_public' => false,
                'metadata' => ['reason' => $reason],
            ]);

            $this->audit->log('grievance.returned_to_triage', $grievance, ['status' => $fromStatus], ['status' => GrievanceStatus::UnderTriage->value], $reason, $actor->id);
        });
    }

    public function transitionStatus(
        Grievance $grievance,
        GrievanceStatus $toStatus,
        ?string $summaryOrReason,
        User $actor
    ): void {
        DB::transaction(function () use ($grievance, $toStatus, $summaryOrReason, $actor) {
            $fromStatus = $grievance->status;
            $updates = ['status' => $toStatus->value];

            // Handle SLA pause when awaiting complainant
            if ($toStatus === GrievanceStatus::AwaitingComplainant && ! $grievance->paused_at) {
                $updates['paused_at'] = now();
            } elseif ($fromStatus === GrievanceStatus::AwaitingComplainant && $grievance->paused_at) {
                $pausedSeconds = now()->diffInSeconds($grievance->paused_at);
                $updates['total_paused_seconds'] = $grievance->total_paused_seconds + $pausedSeconds;
                $updates['paused_at'] = null;
                if ($grievance->due_at) {
                    $updates['due_at'] = $grievance->due_at->addSeconds($pausedSeconds);
                }
            }

            if ($toStatus === GrievanceStatus::Addressed) {
                $updates['addressed_at'] = $grievance->addressed_at ?? now();
                if ($summaryOrReason) {
                    $updates['resolution_summary'] = $summaryOrReason;
                }
            }

            if ($toStatus === GrievanceStatus::Closed) {
                $updates['closed_at'] = now();
                if (! $grievance->addressed_at) {
                    $updates['addressed_at'] = now();
                }
            }

            if ($toStatus === GrievanceStatus::Escalated) {
                GrievanceEscalation::create([
                    'grievance_id' => $grievance->id,
                    'escalation_level' => $grievance->escalations()->count() + 1,
                    'reason' => $summaryOrReason ?: 'Escalated for senior review.',
                    'escalated_by' => $actor->id,
                ]);
            }

            $grievance->update($updates);

            GrievanceEvent::create([
                'grievance_id' => $grievance->id,
                'actor_id' => $actor->id,
                'event_type' => 'status_changed',
                'from_status' => $fromStatus->value,
                'to_status' => $toStatus->value,
                'description' => "Status updated to {$toStatus->label()}.".($summaryOrReason ? " {$summaryOrReason}" : ''),
                'is_public' => true,
            ]);

            $this->audit->log('grievance.status_changed', $grievance, ['status' => $fromStatus->value], ['status' => $toStatus->value], $summaryOrReason, $actor->id);
        });
    }

    public function addMessage(Grievance $grievance, string $messageType, string $body, User $actor): GrievanceMessage
    {
        return DB::transaction(function () use ($grievance, $messageType, $body, $actor) {
            $message = GrievanceMessage::create([
                'grievance_id' => $grievance->id,
                'user_id' => $actor->id,
                'message_type' => $messageType,
                'body' => $body,
            ]);

            $isPublic = in_array($messageType, ['public_response', 'clarification_request'], true);

            GrievanceEvent::create([
                'grievance_id' => $grievance->id,
                'actor_id' => $actor->id,
                'event_type' => $isPublic ? 'public_response_added' : 'internal_note_added',
                'description' => $isPublic ? 'An official response was posted for the complainant.' : 'Internal staff note recorded.',
                'is_public' => $isPublic,
            ]);

            $this->audit->log('grievance.message_added', $grievance, null, ['message_type' => $messageType], null, $actor->id);

            return $message;
        });
    }
}
