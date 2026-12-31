<?php

namespace Tests\Feature;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Mda;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DocumentLibrarySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentLibraryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(DocumentLibrarySeeder::class);
    }

    private function createPublisher(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach(Role::where('name', 'content_publisher')->first());

        return $user;
    }

    public function test_admin_can_upload_pdf_and_unsupported_file_is_rejected(): void
    {
        Storage::fake('local');
        $publisher = $this->createPublisher();
        $category = DocumentCategory::first();
        $mda = Mda::factory()->create();

        // Unsupported executable file rejected
        $this->actingAs($publisher)
            ->post(route('admin.documents.store'), [
                'title' => 'Bad File Test',
                'category_id' => $category->id,
                'description' => 'Should fail validation.',
                'status' => 'draft',
                'file' => UploadedFile::fake()->create('malware.php', 20, 'application/x-php'),
            ])
            ->assertSessionHasErrors('file');

        // Valid PDF uploaded successfully
        $this->actingAs($publisher)
            ->post(route('admin.documents.store'), [
                'title' => 'Plateau State SABER Action Plan 2026',
                'category_id' => $category->id,
                'mda_id' => $mda->id,
                'document_type' => 'State Action Plan',
                'description' => 'Official state action plan for business enabling reforms.',
                'status' => 'published',
                'reference_number' => 'PL-SAP-2026',
                'version_number' => '1.0',
                'publication_date' => '2026-12-01',
                'keywords' => 'saber, action plan, reforms',
                'file' => UploadedFile::fake()->create('action-plan.pdf', 250, 'application/pdf'),
            ])
            ->assertRedirect();

        $doc = Document::where('title', 'Plateau State SABER Action Plan 2026')->firstOrFail();
        $this->assertEquals(DocumentStatus::Published, $doc->status);
        $this->assertEquals(1, $doc->versions()->count());
        Storage::disk('local')->assertExists($doc->file_path);
    }

    public function test_admin_can_edit_metadata_and_displayed_upload_datetime_and_replace_file(): void
    {
        Storage::fake('local');
        $publisher = $this->createPublisher();
        $category = DocumentCategory::first();

        $this->actingAs($publisher)->post(route('admin.documents.store'), [
            'title' => 'Initial Guidelines',
            'category_id' => $category->id,
            'description' => 'Initial description.',
            'status' => 'published',
            'file' => UploadedFile::fake()->create('guide-v1.pdf', 100, 'application/pdf'),
        ]);

        $doc = Document::firstOrFail();
        $originalUploadedAt = $doc->uploaded_at->toIso8601String();

        // Edit metadata + displayed upload date/time independently
        $this->actingAs($publisher)
            ->put(route('admin.documents.update', $doc), [
                'title' => 'Updated Guidelines 2026',
                'category_id' => $category->id,
                'description' => 'Updated metadata description.',
                'publication_date' => '2026-11-15',
                'display_upload_date' => '2026-11-20',
                'display_upload_time' => '09:45',
                'reference_number' => 'REF-99',
                'version_number' => '1.1',
                'keywords' => 'guidelines, 2026',
            ])
            ->assertRedirect();

        $doc->refresh();
        $this->assertEquals('Updated Guidelines 2026', $doc->title);
        $this->assertEquals('2026-11-20', $doc->display_upload_date->toDateString());
        $this->assertEquals('09:45', $doc->display_upload_time);
        $this->assertEquals($originalUploadedAt, $doc->uploaded_at->toIso8601String());

        // Replace file and retain version history
        $this->actingAs($publisher)
            ->post(route('admin.documents.replace-file', $doc), [
                'file' => UploadedFile::fake()->create('guide-v2.pdf', 150, 'application/pdf'),
                'version_number' => '2.0',
                'notes' => 'Corrected annexure table.',
            ])
            ->assertRedirect();

        $doc->refresh();
        $this->assertEquals('guide-v2.pdf', $doc->original_filename);
        $this->assertEquals('2.0', $doc->version_number);
        $this->assertEquals(2, $doc->versions()->count());
    }

    public function test_public_search_filter_sidebar_preview_download_and_unpublished_protection(): void
    {
        Storage::fake('local');
        $publisher = $this->createPublisher();
        $catA = DocumentCategory::where('slug', 'state-action-plans')->firstOrFail();
        $catB = DocumentCategory::where('slug', 'guidelines-and-manuals')->firstOrFail();

        $this->actingAs($publisher)->post(route('admin.documents.store'), [
            'title' => 'Public Reform Roadmap 2026',
            'category_id' => $catA->id,
            'document_type' => 'State Action Plan',
            'description' => 'Published roadmap for businesses.',
            'publication_date' => '2026-05-10',
            'status' => 'published',
            'file' => UploadedFile::fake()->create('roadmap.pdf', 120, 'application/pdf'),
        ]);

        $this->actingAs($publisher)->post(route('admin.documents.store'), [
            'title' => 'Internal Draft Manual',
            'category_id' => $catB->id,
            'document_type' => 'Manual',
            'description' => 'Unpublished draft.',
            'publication_date' => '2025-02-01',
            'status' => 'draft',
            'file' => UploadedFile::fake()->create('draft.pdf', 80, 'application/pdf'),
        ]);

        auth()->logout();

        $publishedDoc = Document::where('title', 'Public Reform Roadmap 2026')->firstOrFail();
        $draftDoc = Document::where('title', 'Internal Draft Manual')->firstOrFail();

        // Public search & filter by category and year
        $this->get(route('documents.index', ['q' => 'Roadmap', 'category' => $catA->slug, 'year' => '2026']))
            ->assertOk()
            ->assertSee('Public Reform Roadmap 2026')
            ->assertSee('openDoc(' . $publishedDoc->id . ')')
            ->assertSee('previewOpen && activeDoc?.is_pdf && enablePdfPreview', false)
            ->assertSee('x-text="activeDoc?.download_url"', false)
            ->assertSee('copyDownloadUrl()', false)
            ->assertSee(route('documents.download', $publishedDoc->slug), false)
            ->assertDontSee('Internal Draft Manual');

        // Public PDF preview
        $this->get(route('documents.preview', $publishedDoc->slug))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        // Public download increments count & logs download
        $this->get(route('documents.download', $publishedDoc->slug))
            ->assertOk()
            ->assertDownload('roadmap.pdf');

        $this->assertEquals(1, $publishedDoc->fresh()->download_count);
        $this->assertDatabaseHas('document_download_logs', ['document_id' => $publishedDoc->id]);

        // Unpublished document inaccessible to public users
        $this->get(route('documents.show', $draftDoc->slug))->assertForbidden();
        $this->get(route('documents.preview', $draftDoc->slug))->assertForbidden();
        $this->get(route('documents.download', $draftDoc->slug))->assertForbidden();
    }

    public function test_unauthorized_staff_cannot_manage_documents_or_settings(): void
    {
        $mda = Mda::factory()->create();
        $officer = User::factory()->create(['mda_id' => $mda->id, 'is_active' => true]);
        $officer->roles()->attach(Role::where('name', 'mda_grm_officer')->first());

        $this->actingAs($officer)->get(route('admin.documents.index'))->assertForbidden();
        $this->actingAs($officer)->get(route('admin.documents.create'))->assertForbidden();
        $this->actingAs($officer)->get(route('admin.document-categories.index'))->assertForbidden();
        $this->actingAs($officer)->get(route('admin.document-settings.index'))->assertForbidden();
    }

    public function test_category_with_documents_cannot_be_deleted_and_settings_can_be_updated(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['is_active' => true]);
        $admin->roles()->attach(Role::where('name', 'super_admin')->first());

        $category = DocumentCategory::first();

        $this->actingAs($admin)->post(route('admin.documents.store'), [
            'title' => 'Protected Category Doc',
            'category_id' => $category->id,
            'description' => 'Doc inside category.',
            'status' => 'draft',
            'file' => UploadedFile::fake()->create('doc.pdf', 50, 'application/pdf'),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.document-categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('document_categories', ['id' => $category->id]);

        $this->actingAs($admin)
            ->put(route('admin.document-settings.update'), [
                'max_file_size_kb' => 5120,
                'allowed_formats' => 'pdf,docx',
                'default_sort' => 'most_downloaded',
                'default_status' => 'pending_review',
                'show_upload_datetime' => '1',
                'show_download_count' => '1',
                'enable_pdf_preview' => '1',
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('system_settings', ['key' => 'doc_default_sort', 'value' => 'most_downloaded']);
    }

    public function test_admin_can_upload_multiple_documents_at_once(): void
    {
        Storage::fake('local');
        $publisher = $this->createPublisher();
        $category = DocumentCategory::first();

        $this->actingAs($publisher)
            ->post(route('admin.documents.store'), [
                'category_id' => $category->id,
                'description' => 'Batch uploaded reform documents.',
                'status' => 'published',
                'files' => [
                    UploadedFile::fake()->create('reform-part-one.pdf', 120, 'application/pdf'),
                    UploadedFile::fake()->create('reform-part-two.pdf', 150, 'application/pdf'),
                ],
            ])
            ->assertRedirect(route('admin.documents.index'));

        $this->assertDatabaseHas('documents', ['original_filename' => 'reform-part-one.pdf']);
        $this->assertDatabaseHas('documents', ['original_filename' => 'reform-part-two.pdf']);

        $docOne = Document::where('original_filename', 'reform-part-one.pdf')->firstOrFail();
        $docTwo = Document::where('original_filename', 'reform-part-two.pdf')->firstOrFail();
        Storage::disk('local')->assertExists($docOne->file_path);
        Storage::disk('local')->assertExists($docTwo->file_path);
    }
}
