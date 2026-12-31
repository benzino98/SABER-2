<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\GrievanceCategory;
use App\Models\GrievanceSlaPolicy;
use App\Models\Mda;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceFee;
use App\Models\ServiceRequirement;
use App\Models\ServiceSla;
use App\Models\ServiceStep;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LocalDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('LocalDemoSeeder skipped: never seed demo records outside local/testing.');

            return;
        }

        // Five clearly labelled [DEMO] MDAs for Plateau State local verification
        $mdasData = [
            [
                'name' => '[DEMO] Plateau State Geographic Information Service',
                'acronym' => 'PLAGIS-DEMO',
                'slug' => 'demo-plagis',
                'description' => 'Demo placeholder for land administration, Certificate of Occupancy and survey services.',
                'address' => '[DEMO] Lands & Survey Secretariat, Jos',
                'email' => 'demo-plagis@example.invalid',
                'phone' => '+234-000-000-0001',
                'office_hours' => 'Mon–Fri, 08:00–16:00 (Demo)',
            ],
            [
                'name' => '[DEMO] Jos Metropolitan Development Board',
                'acronym' => 'JMDB-DEMO',
                'slug' => 'demo-jmdb',
                'description' => 'Demo placeholder for building plan approvals and development permits.',
                'address' => '[DEMO] Development Board House, Jos',
                'email' => 'demo-jmdb@example.invalid',
                'phone' => '+234-000-000-0002',
                'office_hours' => 'Mon–Fri, 08:00–16:00 (Demo)',
            ],
            [
                'name' => '[DEMO] Plateau State Internal Revenue Service',
                'acronym' => 'PSIRS-DEMO',
                'slug' => 'demo-psirs',
                'description' => 'Demo placeholder for state tax registration, levies and clearance.',
                'address' => '[DEMO] Revenue House, Jos',
                'email' => 'demo-psirs@example.invalid',
                'phone' => '+234-000-000-0003',
                'office_hours' => 'Mon–Fri, 08:00–16:00 (Demo)',
            ],
            [
                'name' => '[DEMO] Ministry of Commerce and Industry',
                'acronym' => 'MCI-DEMO',
                'slug' => 'demo-mci',
                'description' => 'Demo placeholder for business premises registration and trade support.',
                'address' => '[DEMO] State Secretariat, Jos',
                'email' => 'demo-mci@example.invalid',
                'phone' => '+234-000-000-0004',
                'office_hours' => 'Mon–Fri, 08:00–16:00 (Demo)',
            ],
            [
                'name' => '[DEMO] Plateau State Infrastructure & Right-of-Way Desk',
                'acronym' => 'PSIRD-DEMO',
                'slug' => 'demo-psird',
                'description' => 'Demo placeholder for fibre-optic Right-of-Way and utility permits.',
                'address' => '[DEMO] Works & Infrastructure Complex, Jos',
                'email' => 'demo-psird@example.invalid',
                'phone' => '+234-000-000-0005',
                'office_hours' => 'Mon–Fri, 08:00–16:00 (Demo)',
            ],
        ];

        $mdas = [];
        foreach ($mdasData as $row) {
            $mdas[$row['slug']] = Mda::query()->updateOrCreate(
                ['slug' => $row['slug']],
                array_merge($row, [
                    'is_active' => true,
                    'is_grm_operational' => true,
                    'is_demo_record' => true,
                ])
            );
        }

        // Plain-language Service Categories (PRD Section 6.2)
        $categoriesData = [
            ['name' => 'Start and Run a Business', 'slug' => 'start-and-run-a-business', 'description' => 'Business premises registration, licences, official fees and service standards.', 'sort_order' => 1],
            ['name' => 'Land and Property', 'slug' => 'land-and-property', 'description' => 'Certificate of Occupancy, land search, registration and survey procedures.', 'sort_order' => 2],
            ['name' => 'Planning and Building', 'slug' => 'planning-and-building', 'description' => 'Building plan approval, development permits and compliance inspections.', 'sort_order' => 3],
            ['name' => 'Infrastructure and Utilities', 'slug' => 'infrastructure-and-utilities', 'description' => 'Right-of-Way for fibre-optic cables, utility infrastructure and road opening permits.', 'sort_order' => 4],
            ['name' => 'Trade and Export', 'slug' => 'trade-and-export', 'description' => 'Exporter guidance, trade fees and commercial levies.', 'sort_order' => 5],
            ['name' => 'Investment and PPP', 'slug' => 'investment-and-ppp', 'description' => 'Investment promotion, incentives and public-private partnership frameworks.', 'sort_order' => 6],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = ServiceCategory::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }

        // Demo Staff Users
        $demoUsers = [
            ['email' => 'superadmin@demo.local', 'name' => '[DEMO] Super Admin', 'role' => 'super_admin', 'mda' => null],
            ['email' => 'grm.manager@demo.local', 'name' => '[DEMO] Central GRM Manager', 'role' => 'central_grm_manager', 'mda' => null],
            ['email' => 'plagis.officer@demo.local', 'name' => '[DEMO] PLAGIS GRM Officer', 'role' => 'mda_grm_officer', 'mda' => $mdas['demo-plagis']->id],
            ['email' => 'jmdb.officer@demo.local', 'name' => '[DEMO] JMDB GRM Officer', 'role' => 'mda_grm_officer', 'mda' => $mdas['demo-jmdb']->id],
            ['email' => 'contributor@demo.local', 'name' => '[DEMO] Content Contributor', 'role' => 'content_contributor', 'mda' => $mdas['demo-mci']->id],
            ['email' => 'publisher@demo.local', 'name' => '[DEMO] Content Publisher', 'role' => 'content_publisher', 'mda' => null],
        ];

        foreach ($demoUsers as $u) {
            $user = User::query()->updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'mda_id' => $u['mda'],
                    'password' => Hash::make('DemoPass!2026'),
                    'is_active' => true,
                    'is_demo_record' => true,
                ]
            );
            $role = Role::query()->where('name', $u['role'])->first();
            if ($role) {
                $user->roles()->sync([$role->id]);
            }
        }

        // Sample [DEMO] Service Profile (Certificate of Occupancy)
        $cofO = Service::query()->updateOrCreate(
            ['slug' => 'demo-obtain-certificate-of-occupancy'],
            [
                'service_category_id' => $categories['land-and-property']->id,
                'lead_mda_id' => $mdas['demo-plagis']->id,
                'title' => '[DEMO] How to obtain a Certificate of Occupancy',
                'summary' => 'Placeholder procedure showing how land title and Certificate of Occupancy applications are structured on the portal. Official fees and timelines require MDA sign-off.',
                'eligibility' => 'Individuals, registered businesses or corporate bodies holding valid land allocation or title documents.',
                'payment_method' => '[DEMO] Approved state revenue bank / official treasury receipt (confirm with PSIRS/PLAGIS)',
                'payment_location' => '[DEMO] Designated revenue pay-point at PLAGIS',
                'office_address' => '[DEMO] Lands & Survey Secretariat, Jos',
                'contact_phone' => '+234-000-000-0001',
                'contact_email' => 'demo-plagis@example.invalid',
                'opening_hours' => 'Mon–Fri, 08:00–16:00',
                'dli_tag' => 'SABER DLI 1 (Internal Tag)',
                'status' => ContentStatus::Published->value,
                'version' => 1,
                'effective_date' => now()->toDateString(),
                'review_date' => now()->addMonths(6)->toDateString(),
                'published_at' => now(),
                'is_demo_record' => true,
            ]
        );

        if ($cofO->steps()->count() === 0) {
            ServiceStep::create(['service_id' => $cofO->id, 'step_number' => 1, 'title' => 'Submit application and title documents', 'description' => 'Present completed application form with survey plan and proof of ownership at the customer service desk.']);
            ServiceStep::create(['service_id' => $cofO->id, 'step_number' => 2, 'title' => 'Verification and site inspection', 'description' => 'Technical officers verify survey coordinates and conduct physical site inspection.']);
            ServiceStep::create(['service_id' => $cofO->id, 'step_number' => 3, 'title' => 'Assessment and official payment', 'description' => 'Pay assessed statutory charges through the approved revenue channel and submit receipt.']);
            ServiceStep::create(['service_id' => $cofO->id, 'step_number' => 4, 'title' => 'Approval and collection', 'description' => 'Collect signed Certificate of Occupancy upon notification.']);

            ServiceRequirement::create(['service_id' => $cofO->id, 'name' => 'Completed Application Form', 'is_mandatory' => true, 'sort_order' => 1]);
            ServiceRequirement::create(['service_id' => $cofO->id, 'name' => 'Certified Survey Plan', 'is_mandatory' => true, 'sort_order' => 2]);
            ServiceRequirement::create(['service_id' => $cofO->id, 'name' => 'Valid Means of Identification / CAC Certificate', 'is_mandatory' => true, 'sort_order' => 3]);

            ServiceFee::create([
                'service_id' => $cofO->id,
                'name' => '[DEMO] Processing Fee (Placeholder — Pending Official Schedule)',
                'amount' => null,
                'currency' => 'NGN',
                'unit' => 'Per application (to be confirmed)',
                'payment_channel' => 'Official state revenue channel only',
                'is_active' => true,
            ]);

            ServiceSla::create([
                'service_id' => $cofO->id,
                'turnaround_value' => null,
                'turnaround_unit' => 'working_days',
                'conditions' => 'Turnaround time will be published once the MDA SLA is formally signed.',
                'is_signed' => false,
            ]);
        }

        // Grievance Categories (PRD Section 8.9)
        $grmCategories = [
            ['name' => 'Delay in a government-to-business service', 'slug' => 'service-delay', 'is_sensitive' => false, 'sort_order' => 1],
            ['name' => 'Unclear or conflicting procedure / requirements', 'slug' => 'unclear-procedure', 'is_sensitive' => false, 'sort_order' => 2],
            ['name' => 'Unofficial payment request or fee discrepancy', 'slug' => 'fee-discrepancy', 'is_sensitive' => true, 'sort_order' => 3],
            ['name' => 'Service-provider conduct or harassment', 'slug' => 'conduct-harassment', 'is_sensitive' => true, 'sort_order' => 4],
            ['name' => 'Poor communication or failure to respond', 'slug' => 'poor-communication', 'is_sensitive' => false, 'sort_order' => 5],
            ['name' => 'Application, permit or approval process concern', 'slug' => 'permit-concern', 'is_sensitive' => false, 'sort_order' => 6],
            ['name' => 'Trade, transport or levy-related issue', 'slug' => 'trade-levy-issue', 'is_sensitive' => false, 'sort_order' => 7],
            ['name' => 'Other / Not sure', 'slug' => 'other-not-sure', 'is_sensitive' => false, 'sort_order' => 8],
        ];

        foreach ($grmCategories as $gc) {
            GrievanceCategory::query()->updateOrCreate(['slug' => $gc['slug']], array_merge($gc, ['is_active' => true]));
        }

        GrievanceSlaPolicy::query()->updateOrCreate(
            ['name' => '[DEMO] Default Provisional SLA Policy (Pending Signed SLAs)'],
            [
                'target_value' => 5,
                'target_unit' => 'working_days',
                'working_hours_start' => '08:00',
                'working_hours_end' => '16:00',
                'working_days' => [1, 2, 3, 4, 5],
                'pause_on_awaiting_complainant' => true,
                'escalation_after_percent' => 100,
                'is_signed' => false,
                'is_active' => true,
            ]
        );
    }
}
