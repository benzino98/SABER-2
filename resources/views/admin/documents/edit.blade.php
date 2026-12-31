@extends('layouts.admin')

@section('title', 'Manage Document: ' . $document->title)

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4 bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-xl font-bold text-[var(--color-ink)]">{{ $document->title }}</h1>
                <x-badge :tone="$document->status->badgeTone()">{{ $document->status->label() }}</x-badge>
            </div>
            <p class="text-xs text-[var(--color-ink-muted)] mt-1">
                File: <strong>{{ $document->original_filename }}</strong> ({{ $document->fileExtension() }}, {{ $document->humanFileSize() }})
                &middot; Immutable System Upload: {{ $document->uploaded_at->timezone(config('portal.display_timezone'))->format('d M Y H:i') }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            @if ($document->isPdf())
                <x-button variant="secondary" size="sm" :href="route('admin.documents.preview', $document)" target="_blank">Preview PDF</x-button>
            @endif
            @can('publish', $document)
                @if ($document->status->value !== 'published')
                    <form method="POST" action="{{ route('admin.documents.publish', $document) }}">
                        @csrf
                        <x-button type="submit" size="sm">Publish</x-button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.documents.unpublish', $document) }}">
                        @csrf
                        <x-button type="submit" variant="secondary" size="sm">Unpublish</x-button>
                    </form>
                @endif
            @endcan
            @can('archive', $document)
                @if ($document->status->value !== 'archived')
                    <form method="POST" action="{{ route('admin.documents.archive', $document) }}">
                        @csrf
                        <x-button type="submit" variant="secondary" size="sm">Archive</x-button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.documents.restore', $document) }}">
                        @csrf
                        <x-button type="submit" size="sm">Restore</x-button>
                    </form>
                @endif
            @endcan
            @can('delete', $document)
                <form method="POST" action="{{ route('admin.documents.destroy', $document) }}" onsubmit="return confirm('Delete this document?');">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="danger" size="sm">Delete</x-button>
                </form>
            @endcan
        </div>
    </div>

    {{-- Independent Metadata Editing --}}
    <form method="POST" action="{{ route('admin.documents.update', $document) }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 space-y-5">
        @csrf
        @method('PUT')
        <h2 class="text-lg font-bold text-[var(--color-ink)] border-b border-[var(--color-border)] pb-2">Edit Document Metadata</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-form-field name="title" label="Document Title" :required="true">
                <input id="title" name="title" type="text" value="{{ old('title', $document->title) }}" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="category_id" label="Category" :required="true">
                <select id="category_id" name="category_id" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $document->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </x-form-field>

            <x-form-field name="mda_id" label="Responsible MDA">
                <select id="mda_id" name="mda_id" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">SABER Secretariat / Cross-cutting</option>
                    @foreach ($mdas as $mda)
                        <option value="{{ $mda->id }}" @selected(old('mda_id', $document->mda_id) == $mda->id)>{{ $mda->name }}</option>
                    @endforeach
                </select>
            </x-form-field>

            <x-form-field name="document_type" label="Document Type">
                <input id="document_type" name="document_type" type="text" value="{{ old('document_type', $document->document_type) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="reference_number" label="Reference Number">
                <input id="reference_number" name="reference_number" type="text" value="{{ old('reference_number', $document->reference_number) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="version_number" label="Version Number">
                <input id="version_number" name="version_number" type="text" value="{{ old('version_number', $document->version_number) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="publication_date" label="Official Publication Date">
                <input id="publication_date" name="publication_date" type="date" value="{{ old('publication_date', $document->publication_date?->format('Y-m-d')) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="display_upload_date" label="Displayed Upload Date">
                <input id="display_upload_date" name="display_upload_date" type="date" value="{{ old('display_upload_date', $document->display_upload_date?->format('Y-m-d')) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="display_upload_time" label="Displayed Upload Time">
                <input id="display_upload_time" name="display_upload_time" type="time" value="{{ old('display_upload_time', $document->display_upload_time) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="author_institution" label="Author / Issuing Institution">
                <input id="author_institution" name="author_institution" type="text" value="{{ old('author_institution', $document->author_institution) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="language" label="Language">
                <input id="language" name="language" type="text" value="{{ old('language', $document->language) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>

            <x-form-field name="keywords" label="Keywords (comma-separated)">
                <input id="keywords" name="keywords" type="text" value="{{ old('keywords', $keywordsString) }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>
        </div>

        <x-form-field name="description" label="Description" :required="true">
            <textarea id="description" name="description" rows="3" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">{{ old('description', $document->description) }}</textarea>
        </x-form-field>

        <div class="flex justify-end">
            <x-button type="submit">Save Metadata Changes</x-button>
        </div>
    </form>

    {{-- Replace Document File --}}
    @can('replace', $document)
        <form method="POST" action="{{ route('admin.documents.replace-file', $document) }}" enctype="multipart/form-data" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 space-y-4">
            @csrf
            <h2 class="text-lg font-bold text-[var(--color-ink)] border-b border-[var(--color-border)] pb-2">Replace Document File (Retains Version History)</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <x-form-field name="file" label="New File" :required="true">
                    <input id="replace_file" name="file" type="file" required class="block w-full text-sm">
                </x-form-field>
                <x-form-field name="version_number" label="New Version Number" :required="true">
                    <input id="replace_version" name="version_number" type="text" value="{{ (int) $document->version_number + 1 }}.0" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                </x-form-field>
                <x-form-field name="notes" label="Replacement Reason / Notes">
                    <input id="replace_notes" name="notes" type="text" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                </x-form-field>
            </div>
            <div class="flex justify-end">
                <x-button type="submit" variant="secondary">Replace File</x-button>
            </div>
        </form>
    @endcan

    {{-- Version History --}}
    <section class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 space-y-3">
        <h2 class="text-base font-bold text-[var(--color-ink)]">File Version History</h2>
        <x-data-table caption="Document versions">
            <x-slot:head>
                <tr>
                    <th scope="col" class="px-4 py-2 text-xs">Version</th>
                    <th scope="col" class="px-4 py-2 text-xs">Original Filename</th>
                    <th scope="col" class="px-4 py-2 text-xs">Size</th>
                    <th scope="col" class="px-4 py-2 text-xs">Uploaded By</th>
                    <th scope="col" class="px-4 py-2 text-xs">Notes</th>
                </tr>
            </x-slot:head>
            @foreach ($document->versions as $ver)
                <tr>
                    <td class="px-4 py-2 text-xs font-semibold">v{{ $ver->version_number }}</td>
                    <td class="px-4 py-2 text-xs">{{ $ver->original_filename }}</td>
                    <td class="px-4 py-2 text-xs">{{ $ver->humanFileSize() }}</td>
                    <td class="px-4 py-2 text-xs">{{ $ver->uploader?->name ?? 'System' }}</td>
                    <td class="px-4 py-2 text-xs text-[var(--color-ink-muted)]">{{ $ver->notes ?? '—' }}</td>
                </tr>
            @endforeach
        </x-data-table>
    </section>
</div>
@endsection
