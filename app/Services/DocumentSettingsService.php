<?php

namespace App\Services;

use App\Models\SystemSetting;

class DocumentSettingsService
{
    public function all(): array
    {
        return [
            'max_file_size_kb' => (int) SystemSetting::getValue('doc_max_file_size_kb', 10240),
            'allowed_formats' => (string) SystemSetting::getValue('doc_allowed_formats', 'pdf,doc,docx,xls,xlsx,ppt,pptx'),
            'default_sort' => (string) SystemSetting::getValue('doc_default_sort', 'newest'),
            'show_upload_datetime' => filter_var(SystemSetting::getValue('doc_show_upload_datetime', '1'), FILTER_VALIDATE_BOOLEAN),
            'show_download_count' => filter_var(SystemSetting::getValue('doc_show_download_count', '1'), FILTER_VALIDATE_BOOLEAN),
            'enable_pdf_preview' => filter_var(SystemSetting::getValue('doc_enable_pdf_preview', '1'), FILTER_VALIDATE_BOOLEAN),
            'default_status' => (string) SystemSetting::getValue('doc_default_status', 'draft'),
        ];
    }

    /**
     * @return array<int, string>
     */
    public function allowedExtensions(): array
    {
        return collect(explode(',', $this->all()['allowed_formats']))
            ->map(fn (string $ext) => strtolower(trim($ext)))
            ->filter()
            ->values()
            ->all();
    }

    public function update(array $data, int $userId): void
    {
        $map = [
            'doc_max_file_size_kb' => [(string) $data['max_file_size_kb'], 'Maximum permitted document upload size in KB'],
            'doc_allowed_formats' => [strtolower(preg_replace('/\s+/', '', $data['allowed_formats'])), 'Comma-separated allowed file extensions'],
            'doc_default_sort' => [$data['default_sort'], 'Default public document listing sort order'],
            'doc_show_upload_datetime' => ! empty($data['show_upload_datetime']) ? ['1', 'Display upload date and time publicly'] : ['0', 'Display upload date and time publicly'],
            'doc_show_download_count' => ! empty($data['show_download_count']) ? ['1', 'Display document download counts publicly'] : ['0', 'Display document download counts publicly'],
            'doc_enable_pdf_preview' => ! empty($data['enable_pdf_preview']) ? ['1', 'Enable embedded PDF preview'] : ['0', 'Enable embedded PDF preview'],
            'doc_default_status' => [$data['default_status'], 'Default status for newly uploaded documents'],
        ];

        foreach ($map as $key => [$value, $description]) {
            SystemSetting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'group' => 'documents',
                    'description' => $description,
                    'updated_by' => $userId,
                ]
            );
        }
    }
}
