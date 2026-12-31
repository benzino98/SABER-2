<?php

namespace App\Http\Requests;

use App\Services\DocumentSettingsService;
use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('documents.upload') ?? false;
    }

    public function rules(DocumentSettingsService $settings): array
    {
        $config = $settings->all();
        $maxKb = $config['max_file_size_kb'];
        $mimes = implode(',', $settings->allowedExtensions());

        return [
            'title' => ['required_without:files', 'nullable', 'string', 'max:255'],
            'category_id' => ['required', 'exists:document_categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'in:draft,pending_review,published,archived'],
            'file' => ['required_without:files', 'nullable', 'file', "max:{$maxKb}", "mimes:{$mimes}"],
            'files' => ['required_without:file', 'nullable', 'array', 'min:1'],
            'files.*' => ['required', 'file', "max:{$maxKb}", "mimes:{$mimes}"],
            'mda_id' => ['nullable', 'exists:mdas,id'],
            'document_type' => ['nullable', 'string', 'max:64'],
            'reference_number' => ['nullable', 'string', 'max:64'],
            'publication_date' => ['nullable', 'date'],
            'display_upload_date' => ['nullable', 'date'],
            'display_upload_time' => ['nullable', 'date_format:H:i'],
            'version_number' => ['nullable', 'string', 'max:32'],
            'keywords' => ['nullable', 'string', 'max:500'],
            'language' => ['nullable', 'string', 'max:32'],
            'author_institution' => ['nullable', 'string', 'max:255'],
        ];
    }
}
