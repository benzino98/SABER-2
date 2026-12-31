@extends('layouts.public')

@section('title', 'Lodge a Complaint — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Grievance Redress', 'url' => route('grm.landing')],
        ['label' => 'Lodge a Complaint'],
    ]" />

    <div>
        <h1 class="text-3xl font-bold text-[var(--color-ink)]">Lodge a Complaint</h1>
        <p class="mt-2 text-sm text-[var(--color-ink-muted)]">
            No account is needed. Required fields are marked with <span class="text-[var(--color-error)]">*</span>.
        </p>
    </div>

    @if ($errors->any())
        <x-alert type="error" title="Please check the form">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <form method="POST" action="{{ route('grm.store') }}" enctype="multipart/form-data" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 sm:p-8 space-y-6">
        @csrf

        <fieldset class="space-y-4">
            <legend class="text-lg font-bold text-[var(--color-ink)] border-b border-[var(--color-border)] pb-2 w-full">
                1. Which MDA or Service Is Involved?
            </legend>

            <x-form-field name="grievance_category_id" label="Complaint Category" :required="true">
                <select id="grievance_category_id" name="grievance_category_id" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">Select category</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('grievance_category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </x-form-field>

            <x-form-field name="selected_mda_id" label="Responsible MDA (if known)" hint="If you are unsure which MDA handles the matter, select 'I am not sure' and the Central GRM desk will route it.">
                <select id="selected_mda_id" name="selected_mda_id" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="not_sure" @selected(old('selected_mda_id', $preselectedMda) === null || old('selected_mda_id') === 'not_sure')>I am not sure which MDA</option>
                    @foreach ($mdas as $mda)
                        <option value="{{ $mda->id }}" @selected((string) old('selected_mda_id', $preselectedMda) === (string) $mda->id)>{{ $mda->name }}</option>
                    @endforeach
                </select>
            </x-form-field>

            <x-form-field name="related_service_id" label="Related Government Service (Optional)">
                <select id="related_service_id" name="related_service_id" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">Not linked to a specific listed service</option>
                    @foreach ($services as $svc)
                        <option value="{{ $svc->id }}" @selected((string) old('related_service_id', $preselectedService) === (string) $svc->id)>{{ $svc->title }}</option>
                    @endforeach
                </select>
            </x-form-field>
        </fieldset>

        <fieldset class="space-y-4">
            <legend class="text-lg font-bold text-[var(--color-ink)] border-b border-[var(--color-border)] pb-2 w-full">
                2. Your Contact Details
            </legend>

            <x-form-field name="complainant_name" label="Full Name (or Business Representative Name)" :required="true">
                <input id="complainant_name" name="complainant_name" type="text" value="{{ old('complainant_name') }}" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-field name="complainant_email" label="Email Address" hint="Provide email, phone, or both.">
                    <input id="complainant_email" name="complainant_email" type="email" value="{{ old('complainant_email') }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                </x-form-field>
                <x-form-field name="complainant_phone" label="Phone Number">
                    <input id="complainant_phone" name="complainant_phone" type="tel" value="{{ old('complainant_phone') }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                </x-form-field>
            </div>
        </fieldset>

        <fieldset class="space-y-4">
            <legend class="text-lg font-bold text-[var(--color-ink)] border-b border-[var(--color-border)] pb-2 w-full">
                3. Describe the Issue
            </legend>

            <x-form-field name="issue_description" label="Description of the Issue" :required="true" hint="Include dates, office visited, or application reference if relevant (minimum 20 characters).">
                <textarea id="issue_description" name="issue_description" rows="5" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">{{ old('issue_description') }}</textarea>
            </x-form-field>

            <x-form-field name="attachments" label="Supporting Documents (Optional)" hint="Allowed: PDF, JPG, PNG, DOC, DOCX (max 5 MB each, up to 3 files). Do not upload passwords, bank card data, or unrelated sensitive personal information.">
                <input id="attachments" name="attachments[]" type="file" multiple class="block w-full text-sm">
            </x-form-field>
        </fieldset>

        <div class="bg-[var(--color-canvas)] border border-[var(--color-border)] rounded p-4 space-y-2">
            <label class="flex items-start gap-2.5 text-sm">
                <input type="checkbox" name="privacy_acknowledged" value="1" @checked(old('privacy_acknowledged')) required class="mt-1 rounded border-[var(--color-border)]">
                <span>
                    I acknowledge the <a href="{{ route('privacy') }}" target="_blank" class="text-[var(--color-primary)] underline">Privacy Notice</a> and consent to my complaint details being processed to address this grievance.
                </span>
            </label>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <x-button variant="secondary" :href="route('grm.landing')">Cancel</x-button>
            <x-button type="submit" size="lg">Submit Complaint</x-button>
        </div>
    </form>
</div>
@endsection
