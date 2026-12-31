<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitGrievanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('selected_mda_id') === 'not_sure' || $this->input('selected_mda_id') === '') {
            $this->merge(['selected_mda_id' => null]);
        }
    }

    public function rules(): array
    {
        $maxKb = config('portal.grm.max_attachment_kb', 5120);
        $mimes = implode(',', config('portal.grm.allowed_mimes', ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx']));

        return [
            'complainant_name' => ['required', 'string', 'max:255'],
            'complainant_email' => ['nullable', 'email', 'max:255', 'required_without:complainant_phone'],
            'complainant_phone' => ['nullable', 'string', 'max:32', 'required_without:complainant_email'],
            'preferred_channel' => ['nullable', 'in:email,sms,phone,any'],
            'grievance_category_id' => ['required', 'exists:grievance_categories,id'],
            'selected_mda_id' => ['nullable', 'exists:mdas,id'],
            'related_service_id' => ['nullable', 'exists:services,id'],
            'issue_description' => ['required', 'string', 'min:20', 'max:5000'],
            'attachments' => ['nullable', 'array', 'max:3'],
            'attachments.*' => ['file', "max:{$maxKb}", "mimes:{$mimes}"],
            'privacy_acknowledged' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'complainant_email.required_without' => 'Please provide at least an email address or a phone number so we can acknowledge and update your complaint.',
            'complainant_phone.required_without' => 'Please provide at least a phone number or an email address so we can acknowledge and update your complaint.',
            'privacy_acknowledged.accepted' => 'You must acknowledge the privacy notice before submitting your complaint.',
        ];
    }
}
