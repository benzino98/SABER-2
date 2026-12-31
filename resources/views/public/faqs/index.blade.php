@extends('layouts.public')

@section('title', 'Frequently Asked Questions — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'FAQs'],
    ]" />

    <h1 class="text-3xl font-bold text-[var(--color-ink)]">Frequently Asked Questions</h1>

    @if ($faqs->isEmpty())
        <x-empty-state title="No FAQs published yet" description="Verified frequently asked questions will appear here." />
    @else
        <div class="space-y-8">
            @foreach ($faqs as $categoryName => $items)
                <section class="space-y-3">
                    <h2 class="text-xl font-bold text-[var(--color-ink)]">{{ $categoryName }}</h2>
                    <div class="divide-y divide-[var(--color-border)] bg-[var(--color-surface)] border border-[var(--color-border)] rounded">
                        @foreach ($items as $faq)
                            <div class="p-5" x-data="{ open: false }">
                                <button
                                    type="button"
                                    @click="open = !open"
                                    :aria-expanded="open.toString()"
                                    class="w-full text-left flex items-center justify-between gap-4 font-semibold text-sm sm:text-base text-[var(--color-ink)]"
                                >
                                    <span>{{ $faq->question }}</span>
                                    <span class="text-[var(--color-primary)] text-lg" aria-hidden="true" x-text="open ? '−' : '+'">+</span>
                                </button>
                                <div x-show="open" x-cloak class="mt-3 text-sm text-[var(--color-ink-muted)] leading-relaxed">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    @endif
</div>
@endsection
