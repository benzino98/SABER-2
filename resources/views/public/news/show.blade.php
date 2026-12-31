@extends('layouts.public')

@section('title', $post->title . ' — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'News & Notices', 'url' => route('news.index')],
        ['label' => $post->title],
    ]" />

    <article class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 sm:p-8 space-y-4">
        <div class="flex flex-wrap items-center gap-2 text-xs text-[var(--color-ink-muted)]">
            <x-badge :tone="$post->type === 'fee_change' ? 'warning' : 'info'">
                {{ str_replace('_', ' ', ucfirst($post->type)) }}
            </x-badge>
            <span>Published: {{ $post->published_at?->format('d M Y') }}</span>
            @if ($post->effective_from)
                <span>&middot; Effective from: {{ $post->effective_from->format('d M Y') }}</span>
            @endif
            @if ($post->consultation_closes_at)
                <span>&middot; Feedback closes: {{ $post->consultation_closes_at->format('d M Y') }}</span>
            @endif
        </div>

        <h1 class="text-2xl sm:text-3xl font-bold text-[var(--color-ink)]">{{ $post->title }}</h1>

        @if ($post->mda || $post->relatedService)
            <div class="text-xs text-[var(--color-ink-muted)] border-y border-[var(--color-border)] py-3 flex flex-wrap gap-4">
                @if ($post->mda)
                    <span><strong>Responsible MDA:</strong> {{ $post->mda->name }}</span>
                @endif
                @if ($post->relatedService)
                    <span>
                        <strong>Affected Service:</strong>
                        <a href="{{ route('services.show', $post->relatedService->slug) }}" class="text-[var(--color-primary)] underline">
                            {{ $post->relatedService->title }}
                        </a>
                    </span>
                @endif
            </div>
        @endif

        <div class="prose max-w-none text-sm sm:text-base text-[var(--color-ink)] leading-relaxed whitespace-pre-line">
            {{ $post->body }}
        </div>
    </article>
</div>
@endsection
