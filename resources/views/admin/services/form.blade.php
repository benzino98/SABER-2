@extends('layouts.admin')

@section('title', $service->exists ? 'Edit Service' : 'New Service')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-[var(--color-ink)]">
            {{ $service->exists ? 'Edit Service: ' . $service->title : 'Create Service Profile' }}
        </h1>
        @if ($service->exists)
            <div class="flex flex-wrap gap-2">
                @if ($service->status?->value === 'draft')
                    <form method="POST" action="{{ route('admin.services.submit-review', $service) }}">
                        @csrf
                        <x-button type="submit" variant="secondary" size="sm">Submit for Review</x-button>
                    </form>
                @endif
                @can('publish', $service)
                    @if ($service->status?->value !== 'published')
                        <form method="POST" action="{{ route('admin.services.publish', $service) }}">
                            @csrf
                            <x-button type="submit" size="sm">Approve &amp; Publish</x-button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.services.archive', $service) }}">
                            @csrf
                            <x-button type="submit" variant="danger" size="sm">Archive</x-button>
                        </form>
                    @endif
                @endcan
            </div>
        @endif
    </div>

    <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 space-y-5">
        @csrf
        @if ($service->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-form-field name="title" label="Plain-Language Service Title" :required="true">
                <input id="title" name="title" type="text" value="{{ old('title', $service->title) }}" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="dli_tag" label="Internal Programme / DLI Tag (Optional)">
                <input id="dli_tag" name="dli_tag" type="text" value="{{ old('dli_tag', $service->dli_tag) }}" placeholder="e.g. SABER DLI 1" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="service_category_id" label="Business Topic / Category" :required="true">
                <select id="service_category_id" name="service_category_id" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">Select category</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('service_category_id', $service->service_category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </x-form-field>

            <x-form-field name="lead_mda_id" label="Responsible Lead MDA" :required="true">
                <select id="lead_mda_id" name="lead_mda_id" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">Select MDA</option>
                    @foreach ($mdas as $mda)
                        <option value="{{ $mda->id }}" @selected(old('lead_mda_id', $service->lead_mda_id) == $mda->id)>{{ $mda->name }}</option>
                    @endforeach
                </select>
            </x-form-field>
        </div>

        <x-form-field name="summary" label="Service Summary" :required="true">
            <textarea id="summary" name="summary" rows="3" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">{{ old('summary', $service->summary) }}</textarea>
        </x-form-field>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-form-field name="office_address" label="Service Office Address">
                <input id="office_address" name="office_address" type="text" value="{{ old('office_address', $service->office_address) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>
            <x-form-field name="contact_phone" label="Service Phone">
                <input id="contact_phone" name="contact_phone" type="text" value="{{ old('contact_phone', $service->contact_phone) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>
            <x-form-field name="contact_email" label="Service Email">
                <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $service->contact_email) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-[var(--color-border)]">
            <x-button variant="secondary" :href="route('admin.services.index')">Cancel</x-button>
            <x-button type="submit">Save Service</x-button>
        </div>
    </form>
</div>
@endsection
