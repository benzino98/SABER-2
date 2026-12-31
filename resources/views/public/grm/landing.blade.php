@extends('layouts.public')

@section('title', 'Central Grievance Redress Mechanism (GRM) — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Grievance Redress (GRM)'],
    ]" />

    <section class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 sm:p-8 space-y-4">
        <h1 class="text-3xl font-bold text-[var(--color-ink)]">Central Grievance Redress Mechanism (GRM)</h1>
        <p class="text-base text-[var(--color-ink-muted)] leading-relaxed">
            Use this single state-wide channel to report delays, unclear procedures, fee discrepancies, or service-delivery concerns involving participating {{ config('portal.state_name') }} Ministries, Departments and Agencies (MDAs). No user account is required.
        </p>

        <div class="pt-3 flex flex-wrap gap-4">
            <x-button :href="route('grm.create')" size="lg">Lodge a Complaint</x-button>
            <x-button :href="route('grm.track')" variant="secondary" size="lg">Track a Complaint</x-button>
        </div>
    </section>

    <section class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 sm:p-8">
        <h2 class="text-xl font-bold text-[var(--color-ink)]">How Your Complaint Is Handled</h2>
        <ol class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
            <li class="border border-[var(--color-border)] rounded p-4">
                <span class="font-bold text-[var(--color-primary)]">1. Submit Centrally</span>
                <p class="mt-1 text-xs text-[var(--color-ink-muted)]">Your complaint is logged in the central state register first.</p>
            </li>
            <li class="border border-[var(--color-border)] rounded p-4">
                <span class="font-bold text-[var(--color-primary)]">2. Acknowledgement</span>
                <p class="mt-1 text-xs text-[var(--color-ink-muted)]">You receive a unique tracking reference number and acknowledgement.</p>
            </li>
            <li class="border border-[var(--color-border)] rounded p-4">
                <span class="font-bold text-[var(--color-primary)]">3. MDA Assignment</span>
                <p class="mt-1 text-xs text-[var(--color-ink-muted)]">The Central GRM desk routes your case to the responsible lead MDA.</p>
            </li>
            <li class="border border-[var(--color-border)] rounded p-4">
                <span class="font-bold text-[var(--color-primary)]">4. Review &amp; Action</span>
                <p class="mt-1 text-xs text-[var(--color-ink-muted)]">Designated MDA officers investigate and record actions taken.</p>
            </li>
            <li class="border border-[var(--color-border)] rounded p-4">
                <span class="font-bold text-[var(--color-primary)]">5. Official Response</span>
                <p class="mt-1 text-xs text-[var(--color-ink-muted)]">You receive a response and can track progress online.</p>
            </li>
            <li class="border border-[var(--color-border)] rounded p-4">
                <span class="font-bold text-[var(--color-primary)]">6. Closure &amp; Audit</span>
                <p class="mt-1 text-xs text-[var(--color-ink-muted)]">Central GRM verifies resolution and preserves an auditable record.</p>
            </li>
        </ol>
    </section>

    <section class="bg-[var(--color-canvas)] border border-[var(--color-border)] rounded p-5 text-xs text-[var(--color-ink-muted)] space-y-2">
        <p><strong>Privacy &amp; Confidentiality:</strong> Personal details and attachments are stored privately and viewed only by authorised Secretariat and MDA staff. Read the <a href="{{ route('privacy') }}" class="text-[var(--color-primary)] underline">Privacy Notice</a>.</p>
        <p><strong>Scope Note:</strong> This portal is the {{ config('portal.state_name') }} Government service-delivery GRM. It is distinct from any separate World Bank programme-level accountability mechanism.</p>
    </section>
</div>
@endsection
