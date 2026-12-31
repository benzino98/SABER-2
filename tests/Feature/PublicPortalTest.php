<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Mda;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_plain_language_navigation_and_actions(): void
    {
        $category = ServiceCategory::factory()->create(['name' => 'Land and Property']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Find a Government Service')
            ->assertSee('Document Library')
            ->assertSee('Lodge a Complaint')
            ->assertSee('Track a Complaint')
            ->assertSee($category->name);
    }

    public function test_service_search_matches_plain_language_and_dli_synonym(): void
    {
        $mda = Mda::factory()->create(['name' => '[DEMO] Land Agency']);
        $cat = ServiceCategory::factory()->create(['name' => 'Land and Property']);

        $service = Service::factory()->create([
            'service_category_id' => $cat->id,
            'lead_mda_id' => $mda->id,
            'title' => 'How to obtain a Certificate of Occupancy',
            'dli_tag' => 'SABER DLI 1',
            'status' => ContentStatus::Published->value,
        ]);

        // Search by plain-language term
        $this->get(route('services.index', ['q' => 'Certificate of Occupancy']))
            ->assertOk()
            ->assertSee($service->title);

        // Search by DLI synonym still returns plain-language service title
        $this->get(route('services.index', ['q' => 'DLI 1']))
            ->assertOk()
            ->assertSee($service->title);
    }

    public function test_service_detail_page_shows_mda_and_report_problem_link(): void
    {
        $mda = Mda::factory()->create(['name' => '[DEMO] Building Authority']);
        $service = Service::factory()->create([
            'lead_mda_id' => $mda->id,
            'title' => 'Get a building permit',
            'status' => ContentStatus::Published->value,
        ]);

        $this->get(route('services.show', $service->slug))
            ->assertOk()
            ->assertSee($service->title)
            ->assertSee($mda->name)
            ->assertSee('Report a Problem with This Service');
    }

    public function test_home_page_displays_recent_published_documents_from_document_library(): void
    {
        $mda = Mda::factory()->create(['acronym' => 'PLAGIS-DEMO']);
        $cat = DocumentCategory::create([
            'name' => 'State Action Plans',
            'slug' => 'state-action-plans',
            'is_active' => true,
        ]);

        $doc = Document::create([
            'title' => 'Plateau State EoDB Action Plan 2026',
            'slug' => 'plateau-eodb-action-plan-2026',
            'description' => 'Official reform roadmap.',
            'category_id' => $cat->id,
            'mda_id' => $mda->id,
            'document_type' => 'State Action Plan',
            'original_filename' => 'action-plan.pdf',
            'stored_filename' => 'action-plan.pdf',
            'file_path' => 'documents/action-plan.pdf',
            'disk' => 'local',
            'mime_type' => 'application/pdf',
            'file_size' => 2048,
            'publication_date' => '2026-06-01',
            'uploaded_at' => now(),
            'status' => DocumentStatus::Published->value,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($doc->title)
            ->assertSee(route('documents.show', $doc->slug))
            ->assertSee(route('documents.download', $doc->slug));
    }
}
