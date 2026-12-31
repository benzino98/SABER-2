<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Mda;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_contributor_can_create_and_submit_service_but_publisher_must_publish(): void
    {
        $mda = Mda::factory()->create();
        $cat = ServiceCategory::factory()->create();

        $contributor = User::factory()->create(['mda_id' => $mda->id, 'is_active' => true]);
        $contributor->roles()->attach(Role::where('name', 'content_contributor')->first());

        $publisher = User::factory()->create(['is_active' => true]);
        $publisher->roles()->attach(Role::where('name', 'content_publisher')->first());

        $this->actingAs($contributor)
            ->post(route('admin.services.store'), [
                'title' => 'Register Business Premises',
                'service_category_id' => $cat->id,
                'lead_mda_id' => $mda->id,
                'summary' => 'Official registration steps for business premises.',
            ])
            ->assertRedirect();

        $service = Service::where('title', 'Register Business Premises')->firstOrFail();
        $this->assertEquals(ContentStatus::Draft, $service->status);

        $this->actingAs($contributor)
            ->post(route('admin.services.submit-review', $service))
            ->assertRedirect();

        $this->assertEquals(ContentStatus::SubmittedForReview, $service->fresh()->status);

        // Contributor cannot publish
        $this->actingAs($contributor)
            ->post(route('admin.services.publish', $service))
            ->assertForbidden();

        // Publisher approves and publishes
        $this->actingAs($publisher)
            ->post(route('admin.services.publish', $service))
            ->assertRedirect();

        $this->assertEquals(ContentStatus::Published, $service->fresh()->status);
    }
}
