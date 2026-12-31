@extends('layouts.admin')

@section('title', 'Document Library Settings')

@section('content')
<div class="space-y-6 max-w-3xl">
    <h1 class="text-2xl font-bold text-[var(--color-ink)]">Document Library Settings</h1>

    <form method="POST" action="{{ route('admin.document-settings.update') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-form-field name="max_file_size_kb" label="Maximum Permitted File Size (KB)" :required="true">
                <input id="max_file_size_kb" name="max_file_size_kb" type="number" min="512" max="51200" value="{{ old('max_file_size_kb', $settings['max_file_size_kb']) }}" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="allowed_formats" label="Allowed Document Formats (comma-separated)" :required="true">
                <input id="allowed_formats" name="allowed_formats" type="text" value="{{ old('allowed_formats', $settings['allowed_formats']) }}" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="default_sort" label="Default Public Listing Order" :required="true">
                <select id="default_sort" name="default_sort" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="newest" @selected($settings['default_sort'] === 'newest')>Newest First</option>
                    <option value="oldest" @selected($settings['default_sort'] === 'oldest')>Oldest First</option>
                    <option value="title" @selected($settings['default_sort'] === 'title')>Title (A–Z)</option>
                    <option value="most_downloaded" @selected($settings['default_sort'] === 'most_downloaded')>Most Downloaded</option>
                </select>
            </x-form-field>

            <x-form-field name="default_status" label="Default Upload Status" :required="true">
                <select id="default_status" name="default_status" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="draft" @selected($settings['default_status'] === 'draft')>Draft</option>
                    <option value="pending_review" @selected($settings['default_status'] === 'pending_review')>Awaiting Publication</option>
                    <option value="published" @selected($settings['default_status'] === 'published')>Published</option>
                </select>
            </x-form-field>
        </div>

        <div class="space-y-2.5 pt-2 border-t border-[var(--color-border)] text-sm">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="show_upload_datetime" value="1" @checked($settings['show_upload_datetime'])>
                <span>Display upload date and time publicly in Document Details sidebar</span>
            </label>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="show_download_count" value="1" @checked($settings['show_download_count'])>
                <span>Display download counts publicly</span>
            </label>
            <label class="flex items-center gap-2">
                <input type="checkbox" name="enable_pdf_preview" value="1" @checked($settings['enable_pdf_preview'])>
                <span>Enable embedded PDF preview in the Document Library</span>
            </label>
        </div>

        <div class="flex justify-end pt-4 border-t border-[var(--color-border)]">
            <x-button type="submit">Save Settings</x-button>
        </div>
    </form>
</div>
@endsection
