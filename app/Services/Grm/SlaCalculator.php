<?php

namespace App\Services\Grm;

use App\Models\GrievanceSlaPolicy;
use Carbon\Carbon;

class SlaCalculator
{
    public function resolvePolicy(?int $mdaId, ?int $categoryId, ?int $serviceId, string $priority = 'normal'): ?GrievanceSlaPolicy
    {
        return GrievanceSlaPolicy::query()
            ->where('is_active', true)
            ->where(function ($q) use ($serviceId, $categoryId, $mdaId) {
                $q->where('service_id', $serviceId)
                    ->orWhere('grievance_category_id', $categoryId)
                    ->orWhere('mda_id', $mdaId)
                    ->orWhere(fn ($sub) => $sub->whereNull('mda_id')->whereNull('grievance_category_id')->whereNull('service_id'));
            })
            ->orderByRaw('CASE WHEN service_id IS NOT NULL THEN 1 WHEN grievance_category_id IS NOT NULL THEN 2 WHEN mda_id IS NOT NULL THEN 3 ELSE 4 END')
            ->first();
    }

    public function calculateDueDate(Carbon $startAt, GrievanceSlaPolicy $policy): Carbon
    {
        $due = $startAt->copy()->timezone(config('portal.display_timezone', 'Africa/Lagos'));

        if ($policy->target_unit === 'hours') {
            return $due->addHours($policy->target_value)->utc();
        }

        if ($policy->target_unit === 'calendar_days') {
            return $due->addDays($policy->target_value)->utc();
        }

        // Default: working_days respecting configured working days (1=Mon .. 7=Sun)
        $workingDays = $policy->working_days ?? [1, 2, 3, 4, 5];
        $remaining = $policy->target_value;

        while ($remaining > 0) {
            $due->addDay();
            if (in_array($due->dayOfWeekIso, $workingDays, true)) {
                $remaining--;
            }
        }

        return $due->utc();
    }
}
