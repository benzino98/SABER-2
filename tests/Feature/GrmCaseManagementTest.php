<?php

namespace Tests\Feature;

use App\Enums\GrievanceStatus;
use App\Models\Grievance;
use App\Models\GrievanceCategory;
use App\Models\GrievanceSlaPolicy;
use App\Models\Mda;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GrmCaseManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_central_triage_assigns_lead_and_supporting_mda_and_enforces_mda_isolation(): void
    {
        Storage::fake('grm_private');

        $mdaA = Mda::factory()->create(['name' => '[DEMO] MDA A', 'acronym' => 'MDAA']);
        $mdaB = Mda::factory()->create(['name' => '[DEMO] MDA B', 'acronym' => 'MDAB']);
        $mdaC = Mda::factory()->create(['name' => '[DEMO] MDA C', 'acronym' => 'MDAC']);

        $category = GrievanceCategory::factory()->create(['is_sensitive' => false]);
        GrievanceSlaPolicy::create([
            'name' => 'Provisional 5-day SLA',
            'target_value' => 5,
            'target_unit' => 'working_days',
            'working_days' => [1, 2, 3, 4, 5],
            'is_active' => true,
        ]);

        $centralManager = User::factory()->create(['is_active' => true]);
        $centralManager->roles()->attach(Role::where('name', 'central_grm_manager')->first());

        $officerA = User::factory()->create(['mda_id' => $mdaA->id, 'is_active' => true]);
        $officerA->roles()->attach(Role::where('name', 'mda_grm_officer')->first());

        $officerC = User::factory()->create(['mda_id' => $mdaC->id, 'is_active' => true]);
        $officerC->roles()->attach(Role::where('name', 'mda_grm_officer')->first());

        // Public submits grievance with private attachment
        $this->post(route('grm.store'), [
            'complainant_name' => 'Bala Musa',
            'complainant_email' => 'bala@example.com',
            'grievance_category_id' => $category->id,
            'issue_description' => 'Building permit inspection has been delayed for two weeks.',
            'attachments' => [UploadedFile::fake()->create('plan.pdf', 100, 'application/pdf')],
            'privacy_acknowledged' => '1',
        ]);

        $grievance = Grievance::firstOrFail();
        $attachment = $grievance->attachments()->firstOrFail();

        // Central GRM Manager assigns to Lead MDA A and Supporting MDA B
        $this->actingAs($centralManager)
            ->post(route('admin.grievances.assign', $grievance), [
                'lead_mda_id' => $mdaA->id,
                'supporting_mda_ids' => [$mdaB->id],
                'assigned_officer_id' => $officerA->id,
                'reason' => 'Primary building permit jurisdiction.',
            ])
            ->assertRedirect();

        $grievance->refresh();
        $this->assertEquals($mdaA->id, $grievance->lead_mda_id);
        $this->assertEquals(GrievanceStatus::Assigned, $grievance->status);
        $this->assertNotNull($grievance->due_at);
        $this->assertTrue($grievance->supportingMdas->contains('id', $mdaB->id));

        // Negative test: MDA C Officer CANNOT view, update, or download attachment
        $this->actingAs($officerC)
            ->get(route('admin.grievances.show', $grievance))
            ->assertForbidden();

        $this->actingAs($officerC)
            ->post(route('admin.grievances.status', $grievance), ['status' => 'addressed'])
            ->assertForbidden();

        $this->actingAs($officerC)
            ->get(route('admin.grievances.attachments.download', [$grievance, $attachment]))
            ->assertForbidden();

        $this->actingAs($officerC)
            ->get(route('admin.grievances.index'))
            ->assertOk()
            ->assertDontSee($grievance->reference_number);

        // MDA A Officer accepts, adds internal note + public response, and marks Addressed
        $this->actingAs($officerA)
            ->post(route('admin.grievances.accept', $grievance))
            ->assertRedirect();

        $this->actingAs($officerA)
            ->post(route('admin.grievances.messages.store', $grievance), [
                'message_type' => 'internal_note',
                'body' => 'Internal verification completed.',
            ])
            ->assertRedirect();

        $this->actingAs($officerA)
            ->post(route('admin.grievances.status', $grievance), [
                'status' => GrievanceStatus::Addressed->value,
                'summary' => 'Inspection completed and permit cleared.',
            ])
            ->assertRedirect();

        $grievance->refresh();
        $this->assertEquals(GrievanceStatus::Addressed, $grievance->status);
        $this->assertNotNull($grievance->addressed_at);
        $this->assertNull($grievance->closed_at);

        // Central GRM Manager closes the case (closed_at distinct from addressed_at)
        $this->actingAs($centralManager)
            ->post(route('admin.grievances.status', $grievance), [
                'status' => GrievanceStatus::Closed->value,
                'summary' => 'Verified with complainant and closed.',
            ])
            ->assertRedirect();

        $this->assertEquals(GrievanceStatus::Closed, $grievance->fresh()->status);
        $this->assertNotNull($grievance->fresh()->closed_at);
    }

    public function test_sensitive_case_is_hidden_from_ordinary_mda_officer(): void
    {
        $mda = Mda::factory()->create();
        $sensitiveCategory = GrievanceCategory::factory()->create(['is_sensitive' => true]);

        $officer = User::factory()->create(['mda_id' => $mda->id, 'is_active' => true]);
        $officer->roles()->attach(Role::where('name', 'mda_grm_officer')->first());

        $grievance = Grievance::create([
            'reference_number' => 'GRM-20261209-SENS01',
            'complainant_name' => 'Protected Whistleblower',
            'complainant_email' => 'protected@example.com',
            'grievance_category_id' => $sensitiveCategory->id,
            'lead_mda_id' => $mda->id,
            'is_sensitive' => true,
            'status' => GrievanceStatus::Assigned->value,
            'issue_description' => 'Allegation of unofficial payment demand.',
            'received_at' => now(),
        ]);

        $this->actingAs($officer)
            ->get(route('admin.grievances.show', $grievance))
            ->assertForbidden();

        $this->actingAs($officer)
            ->get(route('admin.grievances.index'))
            ->assertOk()
            ->assertDontSee('GRM-20261209-SENS01');
    }
}
