<?php

namespace Tests\Unit;

use App\Models\GrievanceSlaPolicy;
use App\Services\Grm\SlaCalculator;
use Carbon\Carbon;
use Tests\TestCase;

class SlaCalculatorTest extends TestCase
{
    public function test_working_days_calculation_skips_weekends(): void
    {
        $calculator = new SlaCalculator();
        $policy = new GrievanceSlaPolicy([
            'target_value' => 3,
            'target_unit' => 'working_days',
            'working_days' => [1, 2, 3, 4, 5],
        ]);

        // Friday 2026-12-11 10:00 Africa/Lagos -> +3 working days = Wednesday 2026-12-16 10:00 Africa/Lagos
        $start = Carbon::create(2026, 12, 11, 10, 0, 0, 'Africa/Lagos')->utc();
        $due = $calculator->calculateDueDate($start, $policy)->timezone('Africa/Lagos');

        $this->assertEquals('2026-12-16 10:00', $due->format('Y-m-d H:i'));
    }

    public function test_hours_calculation_adds_exact_hours(): void
    {
        $calculator = new SlaCalculator();
        $policy = new GrievanceSlaPolicy([
            'target_value' => 48,
            'target_unit' => 'hours',
        ]);

        $start = Carbon::create(2026, 12, 9, 9, 0, 0, 'UTC');
        $due = $calculator->calculateDueDate($start, $policy);

        $this->assertEquals('2026-12-11 09:00', $due->format('Y-m-d H:i'));
    }
}
