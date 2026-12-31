@extends('layouts.public')

@section('title', $document->title . ' — Document Library')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Document Library', 'url' => route('documents.index')],
        ['label' => $document->title],
    ]" />

    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="max-w-3xl">
                <div class="flex flex-wrap gap-2 mb-2">
                    <x-badge tone="info">{{ $document->document_type }}</x-badge>
                    @if ($document->category)
                        <x-badge>{{ $document->category->name }}</x-badge>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-[var(--color-ink)]">{{ $document->title }}</h1>
                <p class="mt-2 text-sm sm:text-base text-[var(--color-ink-muted)] leading-relaxed">{{ $document->description }}</p>
            </div>
            <x-button :href="route('documents.download', $document->slug)">Download ({{ $document->humanFileSize() }})</x-button>
        </div>

        <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 border-y border-[var(--color-border)] py-4 text-xs">
            <div>
                <dt class="font-semibold text-[var(--color-ink-muted)]">Responsible MDA</dt>
                <dd class="mt-0.5 text-[var(--color-ink)]">{{ $document->mda?->name ?? 'SABER Secretariat' }}</dd>
            </div>
            <div>
                <dt class="font-semibold text-[var(--color-ink-muted)]">Publication Date</dt>
                <dd class="mt-0.5 text-[var(--color-ink)]">{{ $document->publication_date?->format('d M Y') ?? '—' }}</dd>
            </div>
            <div>
                <dt class="font-semibold text-[var(--color-ink-muted)]">Reference / Version</dt>
                <dd class="mt-0.5 text-[var(--color-ink)]">{{ $document->reference_number ?? '—' }} (v{{ $document->version_number }})</dd>
            </div>
            @if ($settings['show_download_count'])
                <div>
                    <dt class="font-semibold text-[var(--color-ink-muted)]">Downloads</dt>
                    <dd class="mt-0.5 text-[var(--color-ink)] font-semibold">{{ $document->download_count }}</dd>
                </div>
            @endif
        </dl>

        @if ($document->isPdf() && $settings['enable_pdf_preview'])
            <div class="border border-[var(--color-border)] rounded overflow-hidden h-[75vh]">
                <iframe src="{{ route('documents.preview', $document->slug) }}" title="PDF Preview: {{ $document->title }}" class="w-full h-full border-0"></iframe>
            </div>
        @else
            <div class="bg-[var(--color-canvas)] border border-[var(--color-border)] rounded p-6 text-center space-y-2">
                <p class="text-sm font-semibold text-[var(--color-ink)]">{{ $document->original_filename }} ({{ $document->fileExtension() }}, {{ $document->humanFileSize() }})</p>
                <p class="text-xs text-[var(--color-ink-muted)]">Inline browser preview is available for PDF documents. Click Download to open this file.</p>
            </div>
        @endif
    </div>
</div>
@endsection
