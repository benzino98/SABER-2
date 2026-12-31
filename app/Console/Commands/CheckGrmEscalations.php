<?php

namespace App\Console\Commands;

use App\Enums\GrievanceStatus;
use App\Models\Grievance;
use App\Models\GrievanceEscalation;
use App\Models\GrievanceEvent;
use Illuminate\Console\Command;

class CheckGrmEscalations extends Command
{
    protected $signature = 'grm:check-escalations';

    protected $description = 'Identify overdue GRM cases past their SLA due date and record escalations';

    public function handle(): int
    {
        $overdueCases = Grievance::query()
            ->whereNotNull('due_at')
            ->whereNull('addressed_at')
            ->whereNotIn('status', [
                GrievanceStatus::Closed->value,
                GrievanceStatus::Rejected->value,
                GrievanceStatus::Escalated->value,
                GrievanceStatus::AwaitingComplainant->value,
            ])
            ->where('due_at', '<', now())
            ->get();

        $count = 0;
        foreach ($overdueCases as $grievance) {
            $from = $grievance->status->value;
            $grievance->update(['status' => GrievanceStatus::Escalated->value]);

            GrievanceEscalation::create([
                'grievance_id' => $grievance->id,
                'escalation_level' => $grievance->escalations()->count() + 1,
                'reason' => 'Automated SLA breach escalation: due date exceeded.',
            ]);

            GrievanceEvent::create([
                'grievance_id' => $grievance->id,
                'event_type' => 'sla_escalated',
                'from_status' => $from,
                'to_status' => GrievanceStatus::Escalated->value,
                'description' => 'Case automatically escalated after exceeding SLA due date.',
                'is_public' => true,
            ]);

            $count++;
        }

        $this->info("Escalated {$count} overdue grievance(s).");

        return self::SUCCESS;
    }
}
