@extends('layouts.public')

@section('title', 'Track a Complaint — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Grievance Redress', 'url' => route('grm.landing')],
        ['label' => 'Track a Complaint'],
    ]" />

    <div>
        <h1 class="text-3xl font-bold text-[var(--color-ink)]">Track a Complaint</h1>
        <p class="mt-2 text-sm text-[var(--color-ink-muted)]">
            Enter your unique GRM reference number to view the current status summary. For privacy, personal details and case responses require a one-time verification code.
        </p>
    </div>

    <form method="GET" action="{{ route('grm.track') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 flex flex-col sm:flex-row gap-3 items-end">
        <div class="flex-1 w-full">
            <label for="reference" class="block text-xs font-semibold text-[var(--color-ink)] mb-1">Reference Number</label>
            <input id="reference" name="reference" type="text" value="{{ $reference }}" placeholder="e.g. GRM-20261209-7K4P2X" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm font-mono uppercase bg-white">
        </div>
        <x-button type="submit">Check Status</x-button>
    </form>

    @if ($notFound)
        <x-alert type="warning" title="Reference number not found">
            No complaint matched <strong>{{ $reference }}</strong>. Please check the reference number or contact the Central GRM Help Desk for assistance with identity verification.
        </x-alert>
    @endif

    @if ($grievance)
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[var(--color-border)] pb-4">
                <div>
                    <p class="text-xs text-[var(--color-ink-muted)]">Reference Number</p>
                    <h2 class="text-xl font-mono font-bold text-[var(--color-ink)]">{{ $grievance->reference_number }}</h2>
                </div>
                <x-badge :tone="$grievance->status->badgeTone()">{{ $grievance->status->label() }}</x-badge>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div>
                    <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Date Received</dt>
                    <dd>{{ $grievance->received_at->timezone(config('portal.display_timezone'))->format('d M Y, H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Assigned Lead MDA</dt>
                    <dd>{{ $grievance->leadMda?->name ?? 'Central GRM Triage' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Date Addressed</dt>
                    <dd>{{ $grievance->addressed_at ? $grievance->addressed_at->timezone(config('portal.display_timezone'))->format('d M Y, H:i') : 'Pending' }}</dd>
                </div>
            </dl>

            <div>
                <h3 class="text-base font-bold text-[var(--color-ink)] mb-3">Public Case Timeline</h3>
                @php
                    $timelineItems = $grievance->events->map(fn ($ev) => [
                        'title' => ucfirst(str_replace('_', ' ', $ev->event_type)),
                        'timestamp' => $ev->created_at->timezone(config('portal.display_timezone'))->format('d M Y, H:i'),
                        'description' => $ev->description,
                    ]);
                @endphp
                <x-status-timeline :events="$timelineItems" />
            </div>

            <div class="border-t border-[var(--color-border)] pt-5">
                @if (! $isVerified)
                    <div class="bg-[var(--color-canvas)] border border-[var(--color-border)] rounded p-4 space-y-3">
                        <h3 class="text-sm font-bold text-[var(--color-ink)]">View Official Responses (Verification Required)</h3>
                        <p class="text-xs text-[var(--color-ink-muted)]">
                            To protect your privacy, official responses and resolution notes are hidden until you verify your contact channel with a 6-digit code.
                        </p>
                        <div class="flex flex-wrap items-end gap-3">
                            <form method="POST" action="{{ route('grm.track.send-code', $grievance->reference_number) }}">
                                @csrf
                                <x-button type="submit" variant="secondary" size="sm">Send Verification Code</x-button>
                            </form>

                            <form method="POST" action="{{ route('grm.track.verify-code', $grievance->reference_number) }}" class="flex items-end gap-2">
                                @csrf
                                <div>
                                    <label for="code" class="sr-only">6-digit verification code</label>
                                    <input id="code" name="code" type="text" maxlength="6" placeholder="6-digit code" required class="rounded border border-[var(--color-border)] px-3 py-1.5 text-sm bg-white w-32 font-mono">
                                </div>
                                <x-button type="submit" size="sm">Verify</x-button>
                            </form>
                        </div>
                        @error('code')
                            <p role="alert" class="text-xs text-[var(--color-error)] font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                @else
                    <div class="space-y-3">
                        <h3 class="text-base font-bold text-[var(--color-ink)]">Official Responses</h3>
                        @if ($grievance->resolution_summary)
                            <x-alert type="success" title="Resolution Summary">
                                {{ $grievance->resolution_summary }}
                            </x-alert>
                        @endif
                        @forelse ($grievance->messages as $msg)
                            <div class="border border-[var(--color-border)] rounded p-3 text-sm bg-[var(--color-canvas)]">
                                <div class="flex justify-between text-xs text-[var(--color-ink-muted)] mb-1">
                                    <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $msg->message_type)) }}</span>
                                    <time>{{ $msg->created_at->timezone(config('portal.display_timezone'))->format('d M Y, H:i') }}</time>
                                </div>
                                <p>{{ $msg->body }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-[var(--color-ink-muted)]">No official responses posted yet.</p>
                        @endforelse
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
