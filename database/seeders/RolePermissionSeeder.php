<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // CMS & Content
            ['name' => 'cms.view', 'label' => 'View CMS content', 'module' => 'cms'],
            ['name' => 'cms.edit', 'label' => 'Create and edit draft content', 'module' => 'cms'],
            ['name' => 'cms.review', 'label' => 'Review submitted content', 'module' => 'cms'],
            ['name' => 'cms.publish', 'label' => 'Approve and publish content', 'module' => 'cms'],

            // GRM
            ['name' => 'grm.view_all', 'label' => 'View all central GRM cases', 'module' => 'grm'],
            ['name' => 'grm.view_mda', 'label' => 'View own MDA GRM cases', 'module' => 'grm'],
            ['name' => 'grm.triage', 'label' => 'Triage, assign and close central GRM cases', 'module' => 'grm'],
            ['name' => 'grm.handle_mda', 'label' => 'Investigate and respond to MDA cases', 'module' => 'grm'],
            ['name' => 'grm.approve_mda', 'label' => 'Review and approve MDA responses', 'module' => 'grm'],
            ['name' => 'grm.view_sensitive', 'label' => 'View restricted/sensitive GRM cases', 'module' => 'grm'],
            ['name' => 'grm.export_pii', 'label' => 'Export complainant contact details', 'module' => 'grm'],

            // Reports & Audit
            ['name' => 'reports.view', 'label' => 'View operational reports', 'module' => 'reports'],
            ['name' => 'reports.export', 'label' => 'Export management reports', 'module' => 'reports'],
            ['name' => 'audit.view', 'label' => 'View audit logs', 'module' => 'audit'],

            // Administration
            ['name' => 'mdas.view', 'label' => 'View MDAs', 'module' => 'admin'],
            ['name' => 'mdas.manage', 'label' => 'Configure MDAs and routing', 'module' => 'admin'],
            ['name' => 'sla.manage', 'label' => 'Configure SLA rules', 'module' => 'admin'],
            ['name' => 'users.manage', 'label' => 'Manage users and roles', 'module' => 'admin'],
            ['name' => 'settings.manage', 'label' => 'Manage system settings', 'module' => 'admin'],

            // Document Library
            ['name' => 'documents.view_public', 'label' => 'View public documents', 'module' => 'documents'],
            ['name' => 'documents.view_unpublished', 'label' => 'View unpublished/draft documents', 'module' => 'documents'],
            ['name' => 'documents.upload', 'label' => 'Upload documents', 'module' => 'documents'],
            ['name' => 'documents.edit', 'label' => 'Edit document metadata', 'module' => 'documents'],
            ['name' => 'documents.replace', 'label' => 'Replace document files', 'module' => 'documents'],
            ['name' => 'documents.publish', 'label' => 'Publish and unpublish documents', 'module' => 'documents'],
            ['name' => 'documents.archive', 'label' => 'Archive and restore documents', 'module' => 'documents'],
            ['name' => 'documents.delete', 'label' => 'Delete documents', 'module' => 'documents'],
            ['name' => 'document_categories.manage', 'label' => 'Manage document categories', 'module' => 'documents'],
            ['name' => 'document_settings.manage', 'label' => 'Manage document library settings', 'module' => 'documents'],
        ];

        foreach ($permissions as $item) {
            Permission::query()->updateOrCreate(
                ['name' => $item['name']],
                ['label' => $item['label'], 'module' => $item['module']]
            );
        }

        $roles = [
            'super_admin' => [
                'label' => 'Platform Super Administrator',
                'description' => 'Full technical administration of platform, users, MDAs and settings.',
                'is_privileged' => true,
                'permissions' => Permission::pluck('name')->all(),
            ],
            'secretariat_admin' => [
                'label' => 'Secretariat Administrator',
                'description' => 'State-wide portal operations and central GRM oversight.',
                'is_privileged' => true,
                'permissions' => [
                    'cms.view', 'cms.edit', 'cms.review', 'cms.publish',
                    'grm.view_all', 'grm.triage', 'grm.view_sensitive', 'grm.export_pii',
                    'reports.view', 'reports.export', 'audit.view',
                    'mdas.view', 'mdas.manage', 'sla.manage', 'users.manage',
                    'documents.view_public', 'documents.view_unpublished', 'documents.upload',
                    'documents.edit', 'documents.replace', 'documents.publish', 'documents.archive',
                    'documents.delete', 'document_categories.manage', 'document_settings.manage',
                ],
            ],
            'central_grm_manager' => [
                'label' => 'Central GRM Manager',
                'description' => 'Triage incoming grievances, route cases, monitor SLAs, escalate and close cases.',
                'is_privileged' => true,
                'permissions' => [
                    'grm.view_all', 'grm.triage', 'grm.view_sensitive', 'grm.export_pii',
                    'reports.view', 'reports.export', 'mdas.view', 'sla.manage',
                ],
            ],
            'mda_grm_supervisor' => [
                'label' => 'MDA GRM Supervisor',
                'description' => 'Monitor cases assigned to own MDA, distribute workload and approve responses.',
                'is_privileged' => true,
                'permissions' => [
                    'grm.view_mda', 'grm.handle_mda', 'grm.approve_mda', 'reports.view',
                ],
            ],
            'mda_grm_officer' => [
                'label' => 'MDA GRM Officer',
                'description' => 'Investigate and update cases assigned to own MDA.',
                'is_privileged' => false,
                'permissions' => [
                    'grm.view_mda', 'grm.handle_mda',
                ],
            ],
            'content_contributor' => [
                'label' => 'Content Contributor',
                'description' => 'Draft and update service pages, publications and announcements.',
                'is_privileged' => false,
                'permissions' => [
                    'cms.view', 'cms.edit',
                    'documents.view_public', 'documents.view_unpublished', 'documents.upload', 'documents.edit',
                ],
            ],
            'content_publisher' => [
                'label' => 'Content Publisher / Approver',
                'description' => 'Review, approve and publish portal content.',
                'is_privileged' => true,
                'permissions' => [
                    'cms.view', 'cms.edit', 'cms.review', 'cms.publish', 'mdas.view',
                    'documents.view_public', 'documents.view_unpublished', 'documents.upload',
                    'documents.edit', 'documents.replace', 'documents.publish', 'documents.archive',
                    'document_categories.manage',
                ],
            ],
            'me_officer' => [
                'label' => 'Monitoring & Evaluation Officer',
                'description' => 'Read-only access to authorised reports and aggregated evidence.',
                'is_privileged' => false,
                'permissions' => [
                    'reports.view', 'reports.export', 'grm.view_all', 'mdas.view',
                ],
            ],
            'independent_verifier' => [
                'label' => 'Independent Verification Reviewer',
                'description' => 'Time-bound, read-only access to verify website content and GRM records.',
                'is_privileged' => false,
                'permissions' => [
                    'cms.view', 'grm.view_all', 'reports.view', 'audit.view', 'mdas.view',
                ],
            ],
        ];

        foreach ($roles as $name => $config) {
            $role = Role::query()->updateOrCreate(
                ['name' => $name],
                [
                    'label' => $config['label'],
                    'description' => $config['description'],
                    'is_privileged' => $config['is_privileged'],
                ]
            );

            $permissionIds = Permission::query()
                ->whereIn('name', $config['permissions'])
                ->pluck('id')
                ->all();

            $role->permissions()->sync($permissionIds);
        }
    }
}
