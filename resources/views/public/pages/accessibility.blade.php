@extends('layouts.public')

@section('title', 'Accessibility Statement — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Accessibility Statement'],
    ]" />

    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 sm:p-8 space-y-4">
        <h1 class="text-3xl font-bold text-[var(--color-ink)]">Accessibility Statement</h1>
        <p class="text-sm text-[var(--color-ink)] leading-relaxed">
            This portal is designed to target <strong>WCAG 2.2 Level AA</strong> compliance. It supports keyboard navigation, skip-to-content links, semantic landmarks, clear focus indicators, responsive mobile layouts and plain-language labels.
        </p>
        <p class="text-sm text-[var(--color-ink-muted)]">
            If you experience any difficulty accessing information or submitting a grievance, please contact the Secretariat help desk.
        </p>
    </div>
</div>
@endsection
