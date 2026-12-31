<?php

namespace Database\Seeders;

use App\Models\DocumentCategory;
use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class DocumentLibrarySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'State Action Plans', 'slug' => 'state-action-plans', 'description' => 'Official state reform action plans and roadmaps.', 'sort_order' => 1],
            ['name' => 'Guidelines and Manuals', 'slug' => 'guidelines-and-manuals', 'description' => 'Operational guidelines, procedures and compliance manuals.', 'sort_order' => 2],
            ['name' => 'Implementation Reports', 'slug' => 'implementation-reports', 'description' => 'Reform implementation updates and progress reports.', 'sort_order' => 3],
            ['name' => 'Performance Assessment Reports', 'slug' => 'performance-assessment-reports', 'description' => 'Independent and internal performance assessment reports.', 'sort_order' => 4],
            ['name' => 'Memoranda and Circulars', 'slug' => 'memoranda-and-circulars', 'description' => 'Official government memoranda, circulars and directives.', 'sort_order' => 5],
            ['name' => 'Business Enabling Reforms', 'slug' => 'business-enabling-reforms', 'description' => 'Laws, executive orders and regulatory instruments supporting EoDB.', 'sort_order' => 6],
            ['name' => 'Grievance Redress and Citizen Engagement', 'slug' => 'grievance-redress-and-citizen-engagement', 'description' => 'GRM charters, citizen engagement frameworks and SLA notices.', 'sort_order' => 7],
            ['name' => 'Monitoring and Evaluation', 'slug' => 'monitoring-and-evaluation', 'description' => 'M&E frameworks, scorecards and verification matrices.', 'sort_order' => 8],
            ['name' => 'Other Publications', 'slug' => 'other-publications', 'description' => 'Additional official SABER and EoDB publications.', 'sort_order' => 9],
        ];

        foreach ($categories as $cat) {
            DocumentCategory::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }

        $defaults = [
            'doc_max_file_size_kb' => ['10240', 'Maximum permitted document upload size in KB'],
            'doc_allowed_formats' => ['pdf,doc,docx,xls,xlsx,ppt,pptx', 'Comma-separated allowed file extensions'],
            'doc_default_sort' => ['newest', 'Default public document listing sort order'],
            'doc_show_upload_datetime' => ['1', 'Display upload date and time publicly'],
            'doc_show_download_count' => ['1', 'Display document download counts publicly'],
            'doc_enable_pdf_preview' => ['1', 'Enable embedded PDF preview'],
            'doc_default_status' => ['draft', 'Default status for newly uploaded documents'],
        ];

        foreach ($defaults as $key => [$value, $description]) {
            SystemSetting::query()->firstOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'documents', 'description' => $description]
            );
        }
    }
}
