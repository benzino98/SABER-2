<?php

namespace Tests\Feature;

use App\Models\Mda;
use App\Models\Publication;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessBoundaryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_mda_officer_cannot_access_user_management_or_audit_logs(): void
    {
        $mda = Mda::factory()->create();
        $officer = User::factory()->create(['mda_id' => $mda->id, 'is_active' => true]);
        $officer->roles()->attach(Role::where('name', 'mda_grm_officer')->first());

        $this->actingAs($officer)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($officer)
            ->get(route('admin.audit-logs.index'))
            ->assertForbidden();
    }

    public function test_content_contributor_can_edit_own_mda_service_but_cannot_publish(): void
    {
        $mdaA = Mda::factory()->create();
        $mdaB = Mda::factory()->create();

        $contributor = User::factory()->create(['mda_id' => $mdaA->id, 'is_active' => true]);
        $contributor->roles()->attach(Role::where('name', 'content_contributor')->first());

        $serviceOwn = Service::factory()->create(['lead_mda_id' => $mdaA->id]);
        $serviceOther = Service::factory()->create(['lead_mda_id' => $mdaB->id]);

        $this->assertTrue($contributor->can('update', $serviceOwn));
        $this->assertFalse($contributor->can('update', $serviceOther));
        $this->assertFalse($contributor->can('publish', $serviceOwn));
    }

    public function test_content_publisher_can_publish_services_and_publications(): void
    {
        $publisher = User::factory()->create(['is_active' => true]);
        $publisher->roles()->attach(Role::where('name', 'content_publisher')->first());

        $service = Service::factory()->create();
        $publication = Publication::factory()->create();

        $this->assertTrue($publisher->can('publish', $service));
        $this->assertTrue($publisher->can('publish', $publication));
    }

    public function test_super_admin_can_access_admin_settings_routes(): void
    {
        $admin = User::factory()->create(['is_active' => true]);
        $admin->roles()->attach(Role::where('name', 'super_admin')->first());

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index'))
            ->assertOk();
    }
}
