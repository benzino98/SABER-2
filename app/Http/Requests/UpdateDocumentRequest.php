<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('documents.edit') ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:document_categories,id'],
            'description' => ['required', 'string', 'max:5000'],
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
