@extends('layouts.admin')

@section('title', 'Upload Document')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-[var(--color-ink)]">Upload New Document</h1>
        <x-button variant="secondary" size="sm" :href="route('admin.documents.index')">Back to Library</x-button>
    </div>

    <form method="POST" action="{{ route('admin.documents.store') }}" enctype="multipart/form-data" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-form-field name="title" label="Document Title" hint="Optional when uploading multiple files (defaults to each filename).">
                <input id="title" name="title" type="text" value="{{ old('title') }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="category_id" label="Document Category" :required="true">
                <select id="category_id" name="category_id" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">Select category</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </x-form-field>

            <x-form-field name="mda_id" label="Responsible MDA (Optional)">
                <select id="mda_id" name="mda_id" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">SABER Secretariat / Cross-cutting</option>
                    @foreach ($mdas as $mda)
                        <option value="{{ $mda->id }}" @selected(old('mda_id') == $mda->id)>{{ $mda->name }}</option>
                    @endforeach
                </select>
            </x-form-field>

            <x-form-field name="document_type" label="Document Type">
                <select id="document_type" name="document_type" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    @foreach (['State Action Plan', 'Guideline', 'Manual', 'Implementation Report', 'Performance Assessment', 'Memorandum / Circular', 'Policy', 'Law / Regulation', 'Form', 'Publication'] as $dt)
                        <option value="{{ $dt }}" @selected(old('document_type', 'Publication') === $dt)>{{ $dt }}</option>
                    @endforeach
                </select>
            </x-form-field>

            <x-form-field name="status" label="Publication Status" :required="true">
                <select id="status" name="status" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="draft" @selected(old('status', $settings['default_status']) === 'draft')>Draft</option>
                    <option value="pending_review" @selected(old('status', $settings['default_status']) === 'pending_review')>Awaiting Publication</option>
                    @if (auth()->user()?->hasPermission('documents.publish'))
                        <option value="published" @selected(old('status', $settings['default_status']) === 'published')>Published</option>
                    @endif
                </select>
            </x-form-field>

            <x-form-field name="files" label="Document File(s)" :required="true" hint="Select one or multiple files. Allowed: {{ strtoupper($settings['allowed_formats']) }} (Max {{ number_format($settings['max_file_size_kb'] / 1024, 1) }} MB each)">
                <input id="files" name="files[]" type="file" multiple required class="block w-full text-sm">
                @error('files.*')
                    <p role="alert" class="mt-1 text-xs font-medium text-[var(--color-error)]">{{ $message }}</p>
                @enderror
            </x-form-field>
        </div>

        <x-form-field name="description" label="Short Description" :required="true">
            <textarea id="description" name="description" rows="3" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">{{ old('description') }}</textarea>
        </x-form-field>

        <div class="border-t border-[var(--color-border)] pt-5 grid grid-cols-1 md:grid-cols-3 gap-4">
            <x-form-field name="reference_number" label="Reference Number">
                <input id="reference_number" name="reference_number" type="text" value="{{ old('reference_number') }}" placeholder="e.g. PL-SABER-2026-01" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="version_number" label="Version Number">
                <input id="version_number" name="version_number" type="text" value="{{ old('version_number', '1.0') }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="language" label="Document Language">
                <input id="language" name="language" type="text" value="{{ old('language', 'English') }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="publication_date" label="Official Publication Date">
                <input id="publication_date" name="publication_date" type="date" value="{{ old('publication_date', now()->toDateString()) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="display_upload_date" label="Displayed Upload Date">
                <input id="display_upload_date" name="display_upload_date" type="date" value="{{ old('display_upload_date', now()->timezone(config('portal.display_timezone'))->toDateString()) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="display_upload_time" label="Displayed Upload Time">
                <input id="display_upload_time" name="display_upload_time" type="time" value="{{ old('display_upload_time', now()->timezone(config('portal.display_timezone'))->format('H:i')) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="author_institution" label="Author / Issuing Institution">
                <input id="author_institution" name="author_institution" type="text" value="{{ old('author_institution') }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <div class="md:col-span-2">
                <x-form-field name="keywords" label="Keywords / Tags (comma-separated)">
                    <input id="keywords" name="keywords" type="text" value="{{ old('keywords') }}" placeholder="e.g. land, CofO, reform, 2026" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                </x-form-field>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-[var(--color-border)]">
            <x-button variant="secondary" :href="route('admin.documents.index')">Cancel</x-button>
            <x-button type="submit">Upload Document</x-button>
        </div>
    </form>
</div>
@endsection
