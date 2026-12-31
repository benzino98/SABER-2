<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('cms.edit') ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'lead_mda_id' => ['required', 'exists:mdas,id'],
            'summary' => ['required', 'string', 'max:2000'],
            'eligibility' => ['nullable', 'string', 'max:2000'],
            'payment_method' => ['nullable', 'string', 'max:255'],
            'payment_location' => ['nullable', 'string', 'max:255'],
            'online_application_url' => ['nullable', 'url', 'max:255'],
            'office_address' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:64'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
            'dli_tag' => ['nullable', 'string', 'max:64'],
            'effective_date' => ['nullable', 'date'],
            'review_date' => ['nullable', 'date'],
            'steps' => ['nullable', 'array'],
            'steps.*.title' => ['required_with:steps', 'string', 'max:255'],
            'steps.*.description' => ['nullable', 'string', 'max:1000'],
            'requirements' => ['nullable', 'array'],
            'requirements.*.name' => ['required_with:requirements', 'string', 'max:255'],
            'requirements.*.is_mandatory' => ['nullable', 'boolean'],
            'fees' => ['nullable', 'array'],
            'fees.*.name' => ['required_with:fees', 'string', 'max:255'],
            'fees.*.amount' => ['nullable', 'numeric', 'min:0'],
            'fees.*.unit' => ['nullable', 'string', 'max:64'],
            'fees.*.payment_channel' => ['nullable', 'string', 'max:255'],
            'turnaround_value' => ['nullable', 'integer', 'min:1'],
            'turnaround_unit' => ['nullable', 'in:hours,working_days,calendar_days'],
            'sla_is_signed' => ['nullable', 'boolean'],
        ];
    }
}
