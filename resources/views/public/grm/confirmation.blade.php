@extends('layouts.public')

@section('title', 'Complaint Submitted — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 sm:p-8 space-y-6">
        <div class="bg-[var(--color-success)] text-white rounded p-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-wider text-white/85">Complaint Registered Centrally</p>
            <p class="mt-2 text-sm">Your unique tracking reference number is:</p>
            <p class="mt-2 text-2xl sm:text-3xl font-mono font-bold tracking-wider">{{ $grievance->reference_number }}</p>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm border-b border-[var(--color-border)] pb-4">
            <div>
                <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Date &amp; Time Received</dt>
                <dd class="font-medium">{{ $grievance->received_at->timezone(config('portal.display_timezone'))->format('d M Y, H:i') }} ({{ config('portal.display_timezone') }})</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Current Status</dt>
                <dd><x-badge :tone="$grievance->status->badgeTone()">{{ $grievance->status->label() }}</x-badge></dd>
            </div>
        </dl>

        <div class="text-sm text-[var(--color-ink-muted)] space-y-2">
            <h2 class="text-base font-bold text-[var(--color-ink)]">What Happens Next</h2>
            <p>An acknowledgement has been queued to your provided contact channel. The Central GRM desk will review and assign your case to the responsible MDA.</p>
            <p>Please save your reference number <strong>{{ $grievance->reference_number }}</strong> to track progress.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <x-button :href="route('grm.track', ['reference' => $grievance->reference_number])">Track This Complaint</x-button>
            <x-button variant="secondary" :href="route('home')">Return to Home</x-button>
        </div>
    </div>
</div>
@endsection
