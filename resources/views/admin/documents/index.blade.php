@extends('layouts.admin')

@section('title', 'Document Library Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[var(--color-ink)]">Document Library Management</h1>
            <p class="text-sm text-[var(--color-ink-muted)]">Upload, categorise, edit metadata, replace files and publish official SABER documents.</p>
        </div>
        @can('create', App\Models\Document::class)
            <x-button :href="route('admin.documents.create')">Upload New Document</x-button>
        @endcan
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4">
            <p class="text-xs font-semibold text-[var(--color-ink-muted)]">Total Documents</p>
            <p class="mt-1 text-2xl font-bold">{{ $counts['total'] }}</p>
        </div>
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4">
            <p class="text-xs font-semibold text-[var(--color-success)]">Published</p>
            <p class="mt-1 text-2xl font-bold text-[var(--color-success)]">{{ $counts['published'] }}</p>
        </div>
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4">
            <p class="text-xs font-semibold text-[var(--color-warning)]">Awaiting Publication</p>
            <p class="mt-1 text-2xl font-bold text-[var(--color-warning)]">{{ $counts['pending_review'] }}</p>
        </div>
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4">
            <p class="text-xs font-semibold text-[var(--color-info)]">Drafts</p>
            <p class="mt-1 text-2xl font-bold text-[var(--color-info)]">{{ $counts['draft'] }}</p>
        </div>
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4">
            <p class="text-xs font-semibold text-[var(--color-ink-muted)]">Archived</p>
            <p class="mt-1 text-2xl font-bold">{{ $counts['archived'] }}</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.documents.index') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4 grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
        <div class="md:col-span-5">
            <label for="q" class="block text-xs font-semibold mb-1">Search Title or Reference</label>
            <input id="q" name="q" type="text" value="{{ request('q') }}" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
        </div>
        <div class="md:col-span-3">
            <label for="category_id" class="block text-xs font-semibold mb-1">Category</label>
            <select id="category_id" name="category_id" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label for="status" class="block text-xs font-semibold mb-1">Status</label>
            <select id="status" name="status" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                <option value="">All</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <x-button type="submit" size="sm" class="w-full">Filter</x-button>
        </div>
    </form>

    <x-data-table caption="Managed documents">
        <x-slot:head>
            <tr>
                <th scope="col" class="px-4 py-3 text-xs">Document</th>
                <th scope="col" class="px-4 py-3 text-xs">Category &amp; MDA</th>
                <th scope="col" class="px-4 py-3 text-xs">File</th>
                <th scope="col" class="px-4 py-3 text-xs">Downloads</th>
                <th scope="col" class="px-4 py-3 text-xs">Status</th>
                <th scope="col" class="px-4 py-3 text-xs text-right">Actions</th>
            </tr>
        </x-slot:head>
        @forelse ($documents as $doc)
            <tr>
                <td class="px-4 py-3">
                    <p class="text-sm font-semibold text-[var(--color-ink)]">{{ $doc->title }}</p>
                    <p class="text-xs text-[var(--color-ink-muted)]">
                        Ref: {{ $doc->reference_number ?? '—' }} &middot; v{{ $doc->version_number }}
                        &middot; Uploaded: {{ $doc->formattedUploadDate() }} {{ $doc->formattedUploadTime() }}
                    </p>
                </td>
                <td class="px-4 py-3 text-xs">
                    <p class="font-medium">{{ $doc->category?->name }}</p>
                    <p class="text-[var(--color-ink-muted)]">{{ $doc->mda?->acronym ?? $doc->mda?->name ?? 'Secretariat' }}</p>
                </td>
                <td class="px-4 py-3 text-xs whitespace-nowrap">
                    {{ $doc->fileExtension() }} ({{ $doc->humanFileSize() }})
                </td>
                <td class="px-4 py-3 text-xs">{{ $doc->download_count }}</td>
                <td class="px-4 py-3 text-xs whitespace-nowrap">
                    <x-badge :tone="$doc->status->badgeTone()">{{ $doc->status->label() }}</x-badge>
                </td>
                <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                    @if ($doc->isPdf())
                        <x-button variant="ghost" size="sm" :href="route('admin.documents.preview', $doc)" target="_blank">Preview</x-button>
                    @endif
                    @can('update', $doc)
                        <x-button variant="secondary" size="sm" :href="route('admin.documents.edit', $doc)">Manage</x-button>
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-sm text-[var(--color-ink-muted)]">No documents uploaded yet.</td>
            </tr>
        @endforelse
    </x-data-table>

    <x-pagination :paginator="$documents" />
</div>
@endsection
