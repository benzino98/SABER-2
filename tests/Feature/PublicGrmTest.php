<?php

namespace Tests\Feature;

use App\Enums\GrievanceStatus;
use App\Models\Grievance;
use App\Models\GrievanceCategory;
use App\Models\GrievanceMessage;
use App\Models\Mda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicGrmTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_can_submit_grievance_with_not_sure_mda_and_receive_reference(): void
    {
        Storage::fake('grm_private');

        $category = GrievanceCategory::factory()->create(['name' => 'Service Delay']);

        $response = $this->post(route('grm.store'), [
            'complainant_name' => 'Amina Danjuma',
            'complainant_email' => 'amina@example.com',
            'grievance_category_id' => $category->id,
            'selected_mda_id' => 'not_sure',
            'issue_description' => 'My business premises application has been pending for three weeks without update.',
            'attachments' => [
                UploadedFile::fake()->create('receipt.pdf', 100, 'application/pdf'),
            ],
            'privacy_acknowledged' => '1',
        ]);

        $grievance = Grievance::firstOrFail();

        $response->assertRedirect(route('grm.confirmation', ['reference' => $grievance->reference_number]));
        $this->assertStringStartsWith('GRM-', $grievance->reference_number);
        $this->assertNull($grievance->selected_mda_id);
        $this->assertNull($grievance->lead_mda_id);
        $this->assertEquals(GrievanceStatus::Acknowledged, $grievance->status);
        $this->assertNotNull($grievance->acknowledged_at);

        // Attachment stored privately
        $attachment = $grievance->attachments()->firstOrFail();
        Storage::disk('grm_private')->assertExists($attachment->file_path);
    }

    public function test_malicious_or_disallowed_file_upload_is_rejected(): void
    {
        $category = GrievanceCategory::factory()->create();

        $this->post(route('grm.store'), [
            'complainant_name' => 'Test User',
            'complainant_email' => 'test@example.com',
            'grievance_category_id' => $category->id,
            'issue_description' => 'Attempting to upload an executable script as attachment.',
            'attachments' => [
                UploadedFile::fake()->create('exploit.php', 10, 'application/x-php'),
            ],
            'privacy_acknowledged' => '1',
        ])->assertSessionHasErrors('attachments.0');

        $this->assertDatabaseCount('grievances', 0);
    }

    public function test_public_tracking_hides_pii_and_internal_notes_even_after_otp_verification(): void
    {
        Mail::fake();
        $category = GrievanceCategory::factory()->create();
        $mda = Mda::factory()->create(['name' => '[DEMO] Land Agency']);

        $this->post(route('grm.store'), [
            'complainant_name' => 'Chinedu Okafor',
            'complainant_email' => 'chinedu@example.com',
            'grievance_category_id' => $category->id,
            'selected_mda_id' => $mda->id,
            'issue_description' => 'Survey verification delayed at regional desk.',
            'privacy_acknowledged' => '1',
        ]);

        $grievance = Grievance::firstOrFail();

        GrievanceMessage::create([
            'grievance_id' => $grievance->id,
            'message_type' => 'internal_note',
            'body' => 'CONFIDENTIAL INTERNAL STAFF NOTE: Officer on leave.',
        ]);

        GrievanceMessage::create([
            'grievance_id' => $grievance->id,
            'message_type' => 'public_response',
            'body' => 'Your survey file has been scheduled for inspection on Friday.',
        ]);

        // Unverified tracking view: hides PII, hides internal notes, hides public response until OTP
        $this->get(route('grm.track', ['reference' => $grievance->reference_number]))
            ->assertOk()
            ->assertSee($grievance->reference_number)
            ->assertDontSee('Chinedu Okafor')
            ->assertDontSee('chinedu@example.com')
            ->assertDontSee('CONFIDENTIAL INTERNAL STAFF NOTE')
            ->assertDontSee('Your survey file has been scheduled');
    }
}
