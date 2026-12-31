@extends('layouts.public')

@section('title', 'News & Official Notices — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'News & Notices'],
    ]" />

    <div class="flex flex-wrap items-baseline justify-between gap-4">
        <h1 class="text-3xl font-bold text-[var(--color-ink)]">News &amp; Official Notices</h1>
        <div class="flex gap-2 text-xs">
            <a href="{{ route('news.index') }}" class="px-3 py-1.5 rounded border {{ ! $type ? 'bg-[var(--color-primary)] text-white border-[var(--color-primary)]' : 'bg-white border-[var(--color-border)]' }}">All</a>
            <a href="{{ route('news.index', ['type' => 'notice']) }}" class="px-3 py-1.5 rounded border {{ $type === 'notice' ? 'bg-[var(--color-primary)] text-white border-[var(--color-primary)]' : 'bg-white border-[var(--color-border)]' }}">Notices</a>
            <a href="{{ route('news.index', ['type' => 'fee_change']) }}" class="px-3 py-1.5 rounded border {{ $type === 'fee_change' ? 'bg-[var(--color-primary)] text-white border-[var(--color-primary)]' : 'bg-white border-[var(--color-border)]' }}">Fee / Procedure Changes</a>
        </div>
    </div>

    @if ($posts->isEmpty())
        <x-empty-state title="No notices published" description="Approved announcements and fee/procedure notices will appear here." />
    @else
        <div class="space-y-4">
            @foreach ($posts as $post)
                <article class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-[var(--color-ink-muted)]">
                        <x-badge :tone="$post->type === 'fee_change' ? 'warning' : 'info'">
                            {{ str_replace('_', ' ', ucfirst($post->type)) }}
                        </x-badge>
                        <time>{{ $post->published_at?->format('d M Y') }}</time>
                        @if ($post->mda)
                            <span>&middot; {{ $post->mda->name }}</span>
                        @endif
                    </div>
                    <h2 class="mt-2 text-lg font-bold text-[var(--color-ink)]">
                        <a href="{{ route('news.show', $post->slug) }}" class="hover:text-[var(--color-primary)] hover:underline">
                            {{ $post->title }}
                        </a>
                    </h2>
                    <p class="mt-1 text-sm text-[var(--color-ink-muted)]">{{ $post->summary }}</p>
                </article>
            @endforeach
        </div>
        <x-pagination :paginator="$posts" />
    @endif
</div>
@endsection
