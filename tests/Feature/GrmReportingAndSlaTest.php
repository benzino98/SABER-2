<?php

namespace Tests\Feature;

use App\Enums\GrievanceStatus;
use App\Models\Grievance;
use App\Models\GrievanceCategory;
use App\Models\Mda;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrmReportingAndSlaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_csv_export_enforces_pii_permission_and_includes_mandatory_fields(): void
    {
        $mda = Mda::factory()->create(['name' => '[DEMO] Land Service']);
        $category = GrievanceCategory::factory()->create();

        Grievance::create([
            'reference_number' => 'GRM-20261209-RPT001',
            'complainant_name' => 'Sadiq Bello',
            'complainant_email' => 'sadiq@example.com',
            'grievance_category_id' => $category->id,
            'lead_mda_id' => $mda->id,
            'status' => GrievanceStatus::Addressed->value,
            'issue_description' => 'Land search delayed beyond expected timeframe.',
            'received_at' => now()->subDays(3),
            'assigned_at' => now()->subDays(2),
            'addressed_at' => now()->subDay(),
            'resolution_summary' => 'Search report issued.',
        ]);

        $meOfficer = User::factory()->create(['is_active' => true]);
        $meOfficer->roles()->attach(Role::where('name', 'me_officer')->first());

        $manager = User::factory()->create(['is_active' => true]);
        $manager->roles()->attach(Role::where('name', 'central_grm_manager')->first());

        // M&E officer can export anonymised register (no PII)
        $anonResponse = $this->actingAs($meOfficer)->get(route('admin.reports.export-csv'));
        $anonResponse->assertOk();
        $csvAnon = $anonResponse->streamedContent();
        $this->assertStringContainsString('GRM-20261209-RPT001', $csvAnon);
        $this->assertStringNotContainsString('Sadiq Bello', $csvAnon);

        // M&E officer cannot export PII
        $this->actingAs($meOfficer)
            ->get(route('admin.reports.export-csv', ['include_pii' => 1]))
            ->assertForbidden();

        // Central GRM manager can export full verification register with PII
        $piiResponse = $this->actingAs($manager)->get(route('admin.reports.export-csv', ['include_pii' => 1]));
        $piiResponse->assertOk();
        $csvPii = $piiResponse->streamedContent();
        $this->assertStringContainsString('Sadiq Bello', $csvPii);
        $this->assertStringContainsString('sadiq@example.com', $csvPii);
        $this->assertStringContainsString('Search report issued.', $csvPii);
    }

    public function test_overdue_grievance_is_escalated_by_scheduled_command(): void
    {
        $mda = Mda::factory()->create();
        $category = GrievanceCategory::factory()->create();

        $grievance = Grievance::create([
            'reference_number' => 'GRM-20261209-OVD001',
            'complainant_name' => 'Grace Yakubu',
            'complainant_email' => 'grace@example.com',
            'grievance_category_id' => $category->id,
            'lead_mda_id' => $mda->id,
            'status' => GrievanceStatus::InProgress->value,
            'issue_description' => 'Overdue case test.',
            'received_at' => now()->subDays(10),
            'due_at' => now()->subDay(),
        ]);

        $this->artisan('grm:check-escalations')->assertExitCode(0);

        $this->assertEquals(GrievanceStatus::Escalated, $grievance->fresh()->status);
        $this->assertDatabaseHas('grievance_escalations', ['grievance_id' => $grievance->id]);
    }
}
