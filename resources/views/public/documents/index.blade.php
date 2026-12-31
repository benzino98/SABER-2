@extends('layouts.public')

@section('title', 'Document Library — ' . config('portal.portal_name'))

@section('content')
<div
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6"
    x-data="{
        docs: @js($sidebarPayloads),
        selectedId: null,
        sidebarOpen: false,
        previewOpen: false,
        copiedUrl: false,
        enablePdfPreview: @js($settings['enable_pdf_preview']),
        showUploadDatetime: @js($settings['show_upload_datetime']),
        showDownloadCount: @js($settings['show_download_count']),
        get activeDoc() {
            return this.selectedId ? (this.docs[this.selectedId] || null) : null;
        },
        openDoc(id) {
            this.selectedId = id;
            this.sidebarOpen = true;
            this.previewOpen = false;
            this.copiedUrl = false;
        },
        closeSidebar() {
            this.sidebarOpen = false;
            this.previewOpen = false;
            this.copiedUrl = false;
        },
        copyDownloadUrl() {
            if (!this.activeDoc?.download_url) return;
            navigator.clipboard?.writeText(this.activeDoc.download_url).then(() => {
                this.copiedUrl = true;
                setTimeout(() => { this.copiedUrl = false; }, 2000);
            });
        },
        openPreview() {
            if (this.activeDoc) {
                this.previewOpen = true;
            }
        }
    }"
    @keydown.escape.window="if (previewOpen) { previewOpen = false } else if (sidebarOpen) { closeSidebar() }"
>
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Document Library'],
    ]" />

    {{-- A. Page Header --}}
    <header class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 border-b border-[var(--color-border)] pb-6">
        <div class="max-w-3xl">
            <h1 class="text-3xl font-bold text-[var(--color-ink)]">Document Library</h1>
            <p class="mt-2 text-sm sm:text-base text-[var(--color-ink-muted)] leading-relaxed">
                Official repository of State Action Plans, guidelines, assessment reports, circulars and business-enabling reform instruments under {{ config('portal.programme_name') }}.
            </p>
        </div>
        <div class="shrink-0 bg-[var(--color-surface)] border border-[var(--color-border)] rounded px-4 py-2.5 text-sm">
            <span class="text-[var(--color-ink-muted)]">Published Documents:</span>
            <strong class="ml-1 text-[var(--color-ink)]">{{ $totalPublished }}</strong>
        </div>
    </header>

    {{-- B. Combined Search & Filters --}}
    <form method="GET" action="{{ route('documents.index') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-4">
                <label for="q" class="block text-xs font-semibold text-[var(--color-ink)] mb-1">Search title, keywords or reference</label>
                <input id="q" name="q" type="search" value="{{ $searchQuery }}" placeholder="Search documents..." class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </div>

            <div class="lg:col-span-2">
                <label for="category" class="block text-xs font-semibold text-[var(--color-ink)] mb-1">Category</label>
                <select id="category" name="category" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="mda" class="block text-xs font-semibold text-[var(--color-ink)] mb-1">Responsible MDA</label>
                <select id="mda" name="mda" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">All MDAs</option>
                    @foreach ($mdas as $mda)
                        <option value="{{ $mda->id }}" @selected((string) request('mda') === (string) $mda->id)>{{ $mda->acronym ?? $mda->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label for="type" class="block text-xs font-semibold text-[var(--color-ink)] mb-1">Document Type</label>
                <select id="type" name="type" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">All Types</option>
                    @foreach ($documentTypes as $dt)
                        <option value="{{ $dt }}" @selected(request('type') === $dt)>{{ $dt }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-1">
                <label for="year" class="block text-xs font-semibold text-[var(--color-ink)] mb-1">Year</label>
                <select id="year" name="year" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">All</option>
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected((string) request('year') === (string) $y)>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-1">
                <label for="sort" class="block text-xs font-semibold text-[var(--color-ink)] mb-1">Sort</label>
                <select id="sort" name="sort" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="newest" @selected($currentSort === 'newest')>Newest</option>
                    <option value="oldest" @selected($currentSort === 'oldest')>Oldest</option>
                    <option value="title" @selected($currentSort === 'title')>Title</option>
                    <option value="most_downloaded" @selected($currentSort === 'most_downloaded')>Most Downloaded</option>
                </select>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-[var(--color-border)]">
            <p class="text-xs text-[var(--color-ink-muted)]">
                Showing {{ $documents->firstItem() ?? 0 }}–{{ $documents->lastItem() ?? 0 }} of {{ $documents->total() }} matching documents. Click any document to inspect metadata in the sidebar.
            </p>
            <div class="flex items-center gap-2">
                @if (request()->hasAny(['q', 'category', 'mda', 'type', 'year', 'sort']))
                    <x-button variant="secondary" size="sm" :href="route('documents.index')">Clear Filters</x-button>
                @endif
                <x-button type="submit" size="sm">Apply Filters</x-button>
            </div>
        </div>
    </form>

    {{-- C. Document Listing --}}
    @if ($documents->isEmpty())
        <x-empty-state title="No matching documents found" description="Try clearing some filters or searching with different keywords.">
            <x-slot:action>
                <x-button variant="secondary" :href="route('documents.index')">Clear Filters</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        <x-data-table caption="Official SABER Document Library">
            <x-slot:head>
                <tr>
                    <th scope="col" class="px-4 py-3 text-xs">Document</th>
                    <th scope="col" class="px-4 py-3 text-xs">Category</th>
                    <th scope="col" class="px-4 py-3 text-xs">Responsible MDA</th>
                    <th scope="col" class="px-4 py-3 text-xs">File</th>
                    <th scope="col" class="px-4 py-3 text-xs">Published</th>
                    <th scope="col" class="px-4 py-3 text-xs text-right">Actions</th>
                </tr>
            </x-slot:head>
            @foreach ($documents as $doc)
                @php
                    $ext = strtolower($doc->fileExtension());
                    $iconLabel = match (true) {
                        $ext === 'pdf' => 'PDF',
                        in_array($ext, ['doc', 'docx']) => 'DOC',
                        in_array($ext, ['xls', 'xlsx', 'csv']) => 'XLS',
                        in_array($ext, ['ppt', 'pptx']) => 'PPT',
                        default => strtoupper($ext),
                    };
                    $iconColor = match ($iconLabel) {
                        'PDF' => 'bg-red-50 text-red-800 border-red-200',
                        'DOC' => 'bg-blue-50 text-blue-800 border-blue-200',
                        'XLS' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        'PPT' => 'bg-amber-50 text-amber-800 border-amber-200',
                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                    };
                @endphp
                <tr
                    class="transition-colors cursor-pointer"
                    :class="selectedId === {{ $doc->id }} && sidebarOpen ? 'bg-[var(--color-primary-soft)] border-l-4 border-l-[var(--color-primary)]' : 'hover:bg-[var(--color-canvas)]/70'"
                    @click="openDoc({{ $doc->id }})"
                >
                    <td class="px-4 py-3.5 align-top">
                        <div class="flex items-start gap-3">
                            <span class="shrink-0 inline-flex items-center justify-center w-10 h-10 rounded border text-[11px] font-bold {{ $iconColor }}" aria-hidden="true">
                                {{ $iconLabel }}
                            </span>
                            <div>
                                <button
                                    type="button"
                                    @click.stop="openDoc({{ $doc->id }})"
                                    class="text-left font-semibold text-sm text-[var(--color-primary)] hover:underline"
                                >
                                    {{ $doc->title }}
                                </button>
                                <p class="text-xs text-[var(--color-ink-muted)] mt-0.5 line-clamp-2">{{ $doc->description }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 align-top text-xs text-[var(--color-ink)]">
                        {{ $doc->category?->name }}
                    </td>
                    <td class="px-4 py-3.5 align-top text-xs text-[var(--color-ink-muted)]">
                        {{ $doc->mda?->acronym ?? $doc->mda?->name ?? 'SABER Secretariat' }}
                    </td>
                    <td class="px-4 py-3.5 align-top whitespace-nowrap text-xs text-[var(--color-ink-muted)]">
                        {{ $doc->fileExtension() }} ({{ $doc->humanFileSize() }})
                    </td>
                    <td class="px-4 py-3.5 align-top whitespace-nowrap text-xs text-[var(--color-ink-muted)]">
                        {{ $doc->publication_date ? $doc->publication_date->format('d M Y') : '—' }}
                    </td>
                    <td class="px-4 py-3.5 align-top whitespace-nowrap text-right space-x-1" @click.stop>
                        <x-button type="button" variant="ghost" size="sm" @click="openDoc({{ $doc->id }})">
                            Details
                        </x-button>
                        <x-button variant="secondary" size="sm" :href="route('documents.download', $doc->slug)">
                            Download
                        </x-button>
                    </td>
                </tr>
            @endforeach
        </x-data-table>

        <x-pagination :paginator="$documents" />
    @endif

    {{-- CORE FEATURE: Document Details Sidebar (Slide-over on Desktop, Full-Screen Modal on Mobile) --}}
    <div
        x-show="sidebarOpen && activeDoc"
        x-cloak
        class="fixed inset-0 z-40 overflow-hidden"
        role="dialog"
        aria-modal="true"
        aria-labelledby="sidebar-doc-title"
    >
        {{-- Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-[var(--color-ink)]/45"
            @click="closeSidebar()"
            aria-hidden="true"
        ></div>

        <div class="fixed inset-0 sm:inset-y-0 sm:left-auto sm:right-0 flex max-w-full sm:pl-10">
            <div
                x-show="sidebarOpen"
                x-transition:enter="transform transition ease-out duration-250"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="w-screen sm:max-w-lg bg-[var(--color-surface)] shadow-2xl border-l border-[var(--color-border)] flex flex-col h-full"
            >
                {{-- Sidebar Header --}}
                <div class="px-6 py-4 bg-[var(--color-ink)] text-white flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[var(--color-accent)]">Document Details</p>
                        <h2 id="sidebar-doc-title" class="mt-0.5 text-lg font-bold leading-snug" x-text="activeDoc?.title"></h2>
                    </div>
                    <button
                        type="button"
                        @click="closeSidebar()"
                        class="p-1.5 rounded border border-white/25 text-white hover:bg-white/15 text-xs font-semibold"
                        aria-label="Close document details sidebar"
                    >
                        Close &times;
                    </button>
                </div>

                {{-- Sidebar Scrollable Body --}}
                <div class="flex-1 overflow-y-auto p-6 space-y-6 text-sm">
                    {{-- 1. DOCUMENT INFORMATION --}}
                    <section class="space-y-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[var(--color-ink-muted)] border-b border-[var(--color-border)] pb-1.5">
                            Document Information
                        </h3>
                        <p class="text-sm text-[var(--color-ink)] leading-relaxed" x-text="activeDoc?.description"></p>
                        <dl class="grid grid-cols-2 gap-3 text-xs">
                            <div>
                                <dt class="font-semibold text-[var(--color-ink-muted)]">Category</dt>
                                <dd class="mt-0.5 text-[var(--color-ink)]" x-text="activeDoc?.category"></dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-[var(--color-ink-muted)]">Document Type</dt>
                                <dd class="mt-0.5 text-[var(--color-ink)]" x-text="activeDoc?.document_type"></dd>
                            </div>
                            <div class="col-span-2">
                                <dt class="font-semibold text-[var(--color-ink-muted)]">Responsible MDA</dt>
                                <dd class="mt-0.5 text-[var(--color-ink)] font-medium" x-text="activeDoc?.mda"></dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-[var(--color-ink-muted)]">Reference Number</dt>
                                <dd class="mt-0.5 font-mono text-[var(--color-ink)]" x-text="activeDoc?.reference_number"></dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-[var(--color-ink-muted)]">Version Number</dt>
                                <dd class="mt-0.5 text-[var(--color-ink)]" x-text="activeDoc?.version_number"></dd>
                            </div>
                        </dl>
                    </section>

                    {{-- 2. PUBLICATION INFORMATION --}}
                    <section class="space-y-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[var(--color-ink-muted)] border-b border-[var(--color-border)] pb-1.5">
                            Publication Information
                        </h3>
                        <dl class="grid grid-cols-2 gap-3 text-xs">
                            <div>
                                <dt class="font-semibold text-[var(--color-ink-muted)]">Official Publication Date</dt>
                                <dd class="mt-0.5 text-[var(--color-ink)]" x-text="activeDoc?.publication_date"></dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-[var(--color-ink-muted)]">Last Updated</dt>
                                <dd class="mt-0.5 text-[var(--color-ink)]" x-text="activeDoc?.updated_at"></dd>
                            </div>
                            <template x-if="showUploadDatetime">
                                <div>
                                    <dt class="font-semibold text-[var(--color-ink-muted)]">Displayed Upload Date</dt>
                                    <dd class="mt-0.5 text-[var(--color-ink)]" x-text="activeDoc?.display_upload_date"></dd>
                                </div>
                            </template>
                            <template x-if="showUploadDatetime">
                                <div>
                                    <dt class="font-semibold text-[var(--color-ink-muted)]">Displayed Upload Time</dt>
                                    <dd class="mt-0.5 text-[var(--color-ink)]" x-text="activeDoc?.display_upload_time"></dd>
                                </div>
                            </template>
                        </dl>
                    </section>

                    {{-- 3. FILE INFORMATION --}}
                    <section class="space-y-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[var(--color-ink-muted)] border-b border-[var(--color-border)] pb-1.5">
                            File Information
                        </h3>
                        <dl class="grid grid-cols-2 gap-3 text-xs">
                            <div class="col-span-2">
                                <dt class="font-semibold text-[var(--color-ink-muted)]">Original Filename</dt>
                                <dd class="mt-0.5 font-mono text-[var(--color-ink)] break-all" x-text="activeDoc?.original_filename"></dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-[var(--color-ink-muted)]">File Format</dt>
                                <dd class="mt-0.5 text-[var(--color-ink)]" x-text="activeDoc?.file_format"></dd>
                            </div>
                            <div>
                                <dt class="font-semibold text-[var(--color-ink-muted)]">File Size</dt>
                                <dd class="mt-0.5 text-[var(--color-ink)]" x-text="activeDoc?.file_size"></dd>
                            </div>
                            <template x-if="showDownloadCount">
                                <div>
                                    <dt class="font-semibold text-[var(--color-ink-muted)]">Download Count</dt>
                                    <dd class="mt-0.5 text-[var(--color-ink)] font-semibold" x-text="activeDoc?.download_count"></dd>
                                </div>
                            </template>
                            <div class="col-span-2">
                                <dt class="font-semibold text-[var(--color-ink-muted)]">Download URL</dt>
                                <dd class="mt-1 flex items-center gap-2">
                                    <span
                                        x-text="activeDoc?.download_url"
                                        class="flex-1 font-mono text-[var(--color-ink)] bg-[var(--color-canvas)] border border-[var(--color-border)] rounded px-2 py-1 break-all select-all"
                                    ></span>
                                    <button
                                        type="button"
                                        @click="copyDownloadUrl()"
                                        class="shrink-0 px-2.5 py-1 rounded border border-[var(--color-border)] bg-white hover:bg-[var(--color-canvas)] text-xs font-semibold text-[var(--color-ink)]"
                                        x-text="copiedUrl ? 'Copied!' : 'Copy'"
                                    ></button>
                                </dd>
                            </div>
                        </dl>
                    </section>
                </div>

                {{-- 4. ACTIONS --}}
                <div class="px-6 py-4 bg-[var(--color-canvas)] border-t border-[var(--color-border)] flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap gap-2">
                        <template x-if="activeDoc?.is_pdf && enablePdfPreview">
                            <button
                                type="button"
                                @click="openPreview()"
                                class="px-4 py-2 rounded border border-[var(--color-primary)] text-[var(--color-primary)] bg-white hover:bg-[var(--color-primary-soft)] text-sm font-semibold"
                            >
                                Preview PDF
                            </button>
                        </template>
                        <a
                            :href="activeDoc?.download_url"
                            class="px-4 py-2 rounded bg-[var(--color-primary)] hover:bg-[var(--color-primary-hover)] text-white text-sm font-semibold"
                        >
                            Download
                        </a>
                    </div>
                    <button
                        type="button"
                        @click="closeSidebar()"
                        class="px-3 py-2 rounded border border-[var(--color-border)] bg-white text-sm font-medium text-[var(--color-ink)] hover:bg-[var(--color-canvas)]"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Embedded PDF Preview Modal --}}
    <div
        x-show="previewOpen && activeDoc"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-6 bg-[var(--color-ink)]/75"
        role="dialog"
        aria-modal="true"
        aria-label="Document Preview"
    >
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded w-full max-w-5xl h-[90vh] flex flex-col overflow-hidden">
            <div class="px-4 py-3 bg-[var(--color-ink)] text-white flex items-center justify-between gap-4 shrink-0">
                <span class="text-sm font-bold truncate" x-text="activeDoc?.title"></span>
                <div class="flex items-center gap-2 shrink-0">
                    <a :href="activeDoc?.preview_url" target="_blank" rel="noopener" class="px-3 py-1 rounded border border-white/25 text-xs font-semibold hover:bg-white/15">Open in New Tab</a>
                    <a :href="activeDoc?.download_url" class="px-3 py-1 rounded bg-[var(--color-primary)] text-white text-xs font-semibold">Download</a>
                    <button type="button" @click="previewOpen = false" class="px-3 py-1 rounded border border-white/25 text-xs font-semibold hover:bg-white/15">Close</button>
                </div>
            </div>
            <div class="flex-1 min-h-0 bg-slate-100">
                <template x-if="previewOpen && activeDoc?.is_pdf && enablePdfPreview">
                    <iframe :src="activeDoc?.preview_url" title="PDF Document Preview" class="w-full h-full min-h-[70vh] border-0"></iframe>
                </template>
                <template x-if="previewOpen && activeDoc && !activeDoc?.is_pdf">
                    <div class="h-full flex flex-col items-center justify-center p-8 text-center space-y-3">
                        <p class="text-base font-semibold text-[var(--color-ink)]">Browser preview is not available for <span x-text="activeDoc?.file_format"></span> files.</p>
                        <p class="text-sm text-[var(--color-ink-muted)]">Please download the document to view it in its native application.</p>
                        <a :href="activeDoc?.download_url" class="px-4 py-2 rounded bg-[var(--color-primary)] text-white text-sm font-semibold">Download Document</a>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
