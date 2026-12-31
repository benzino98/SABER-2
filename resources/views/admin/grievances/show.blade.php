@extends('layouts.admin')

@section('title', 'Case ' . $grievance->reference_number)

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4 bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5">
        <div>
            <p class="text-xs text-[var(--color-ink-muted)]">Grievance Reference</p>
            <h1 class="text-2xl font-mono font-bold text-[var(--color-ink)]">{{ $grievance->reference_number }}</h1>
            <p class="text-xs text-[var(--color-ink-muted)] mt-1">
                Received: {{ $grievance->received_at->timezone(config('portal.display_timezone'))->format('d M Y, H:i') }} ({{ config('portal.display_timezone') }})
                @if ($grievance->due_at)
                    &middot; SLA Due: <strong>{{ $grievance->due_at->timezone(config('portal.display_timezone'))->format('d M Y, H:i') }}</strong>
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            @if ($grievance->isOverdue())
                <x-badge tone="error">Overdue</x-badge>
            @endif
            <x-badge :tone="$grievance->status->badgeTone()">{{ $grievance->status->label() }}</x-badge>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-6">
            {{-- Case Details & Complainant Info --}}
            <section class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 space-y-4">
                <h2 class="text-base font-bold text-[var(--color-ink)] border-b border-[var(--color-border)] pb-2">Complaint Details</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div>
                        <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Complainant Name</dt>
                        <dd class="font-medium">{{ $grievance->complainant_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Contact Information</dt>
                        <dd class="text-xs">
                            {{ $grievance->complainant_email ?? '—' }}<br>
                            {{ $grievance->complainant_phone ?? '' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Category</dt>
                        <dd>{{ $grievance->category?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Lead MDA / Supporting MDAs</dt>
                        <dd>
                            <strong>{{ $grievance->leadMda?->name ?? 'Unassigned (Central Triage)' }}</strong>
                            @if ($grievance->supportingMdas->isNotEmpty())
                                <div class="text-xs text-[var(--color-ink-muted)] mt-0.5">
                                    Supporting: {{ $grievance->supportingMdas->pluck('acronym')->implode(', ') }}
                                </div>
                            @endif
                        </dd>
                    </div>
                </dl>

                <div>
                    <h3 class="text-xs font-semibold text-[var(--color-ink-muted)] mb-1">Original Issue Description</h3>
                    <div class="bg-[var(--color-canvas)] border border-[var(--color-border)] rounded p-3 text-sm whitespace-pre-line">
                        {{ $grievance->issue_description }}
                    </div>
                </div>

                @if ($grievance->attachments->isNotEmpty())
                    <div>
                        <h3 class="text-xs font-semibold text-[var(--color-ink-muted)] mb-1">Private Attachments</h3>
                        <ul class="text-xs space-y-1">
                            @foreach ($grievance->attachments as $att)
                                <li>
                                    <a href="{{ route('admin.grievances.attachments.download', [$grievance, $att]) }}" class="text-[var(--color-primary)] underline">
                                        {{ $att->file_name }}
                                    </a>
                                    ({{ number_format($att->file_size / 1024, 1) }} KB)
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>

            {{-- Messages: Internal Notes vs Public Responses --}}
            <section class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 space-y-4">
                <h2 class="text-base font-bold text-[var(--color-ink)] border-b border-[var(--color-border)] pb-2">Case Notes &amp; Complainant Communications</h2>

                <div class="space-y-3">
                    @forelse ($grievance->messages as $msg)
                        <div class="rounded p-3 border text-sm {{ $msg->message_type === 'internal_note' ? 'bg-[var(--color-warning-soft)] border-[var(--color-accent)]/40' : 'bg-[var(--color-info-soft)] border-[var(--color-info)]/30' }}">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-bold">
                                    {{ $msg->message_type === 'internal_note' ? 'INTERNAL NOTE (Staff Only)' : 'OFFICIAL RESPONSE (Visible to Complainant)' }}
                                    @if ($msg->user)
                                        — {{ $msg->user->name }}
                                    @endif
                                </span>
                                <time class="text-[var(--color-ink-muted)]">{{ $msg->created_at->timezone(config('portal.display_timezone'))->format('d M Y H:i') }}</time>
                            </div>
                            <p class="whitespace-pre-line">{{ $msg->body }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-[var(--color-ink-muted)]">No notes or responses recorded yet.</p>
                    @endforelse
                </div>

                @can('handleMda', $grievance)
                    <form method="POST" action="{{ route('admin.grievances.messages.store', $grievance) }}" class="pt-4 border-t border-[var(--color-border)] space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <x-form-field name="message_type" label="Message Visibility" :required="true">
                                <select id="message_type" name="message_type" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                                    <option value="internal_note">Internal Staff Note (Hidden from Public)</option>
                                    <option value="public_response">Complainant-Visible Response</option>
                                    <option value="clarification_request">Request Clarification from Complainant</option>
                                </select>
                            </x-form-field>
                        </div>
                        <x-form-field name="body" label="Message" :required="true">
                            <textarea id="body" name="body" rows="3" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white"></textarea>
                        </x-form-field>
                        <x-button type="submit" size="sm">Record Message</x-button>
                    </form>
                @endcan
            </section>
        </div>

        <div class="lg:col-span-5 space-y-6">
            {{-- Central Triage & MDA Assignment --}}
            @can('triage', $grievance)
                <section class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 space-y-4">
                    <h2 class="text-base font-bold text-[var(--color-ink)]">Central Triage &amp; MDA Assignment</h2>
                    <form method="POST" action="{{ route('admin.grievances.assign', $grievance) }}" class="space-y-3">
                        @csrf
                        <x-form-field name="lead_mda_id" label="Lead Responsible MDA" :required="true">
                            <select id="lead_mda_id" name="lead_mda_id" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                                <option value="">Select Lead MDA</option>
                                @foreach ($mdas as $mda)
                                    <option value="{{ $mda->id }}" @selected($grievance->lead_mda_id === $mda->id || (! $grievance->lead_mda_id && $grievance->selected_mda_id === $mda->id))>
                                        {{ $mda->name }}
                                    </option>
                                @endforeach
                            </select>
                        </x-form-field>

                        <x-form-field name="supporting_mda_ids" label="Supporting MDAs (Optional)">
                            <select id="supporting_mda_ids" name="supporting_mda_ids[]" multiple class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white h-24">
                                @foreach ($mdas as $mda)
                                    <option value="{{ $mda->id }}" @selected($grievance->supportingMdas->contains('id', $mda->id))>
                                        {{ $mda->name }}
                                    </option>
                                @endforeach
                            </select>
                        </x-form-field>

                        @if ($mdaOfficers->isNotEmpty())
                            <x-form-field name="assigned_officer_id" label="Assign MDA Officer (Optional)">
                                <select id="assigned_officer_id" name="assigned_officer_id" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                                    <option value="">Unassigned within MDA</option>
                                    @foreach ($mdaOfficers as $officer)
                                        <option value="{{ $officer->id }}" @selected($grievance->assigned_officer_id === $officer->id)>{{ $officer->name }}</option>
                                    @endforeach
                                </select>
                            </x-form-field>
                        @endif

                        <x-form-field name="reason" label="Assignment / Reassignment Note">
                            <input id="reason" name="reason" type="text" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                        </x-form-field>

                        <x-button type="submit" size="sm" class="w-full">Assign / Reassign Case</x-button>
                    </form>
                </section>
            @endcan

            {{-- MDA Handling & Status Transitions --}}
            @can('handleMda', $grievance)
                <section class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 space-y-4">
                    <h2 class="text-base font-bold text-[var(--color-ink)]">Case Actions &amp; Status</h2>

                    @if ($grievance->status->value === 'assigned')
                        <form method="POST" action="{{ route('admin.grievances.accept', $grievance) }}">
                            @csrf
                            <x-button type="submit" size="sm" class="w-full">Accept Case Ownership</x-button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.grievances.status', $grievance) }}" class="space-y-3">
                        @csrf
                        <x-form-field name="status" label="Update Status" :required="true">
                            <select id="status" name="status" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                                @foreach ($statuses as $st)
                                    @if (in_array($st->value, ['in_progress', 'awaiting_complainant', 'escalated', 'response_submitted', 'addressed', 'closed', 'reopened', 'rejected'], true))
                                        <option value="{{ $st->value }}" @selected($grievance->status === $st)>{{ $st->label() }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </x-form-field>

                        <x-form-field name="summary" label="Action / Resolution Summary">
                            <textarea id="summary" name="summary" rows="2" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white"></textarea>
                        </x-form-field>

                        <x-button type="submit" size="sm" class="w-full">Update Status</x-button>
                    </form>

                    @if ($grievance->lead_mda_id)
                        <form method="POST" action="{{ route('admin.grievances.return-triage', $grievance) }}" class="pt-3 border-t border-[var(--color-border)] space-y-2">
                            @csrf
                            <label for="return_reason" class="block text-xs font-semibold text-[var(--color-ink-muted)]">Return to Central Triage (if misrouted)</label>
                            <input id="return_reason" name="reason" type="text" required placeholder="Reason for returning..." class="w-full rounded border border-[var(--color-border)] px-3 py-1.5 text-xs bg-white">
                            <x-button type="submit" variant="secondary" size="sm" class="w-full">Return to Central Triage</x-button>
                        </form>
                    @endif
                </section>
            @endcan

            {{-- Immutable Case Event History --}}
            <section class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 space-y-3">
                <h2 class="text-base font-bold text-[var(--color-ink)]">Audit &amp; Event Timeline</h2>
                @php
                    $events = $grievance->events->map(fn ($ev) => [
                        'title' => ucfirst(str_replace('_', ' ', $ev->event_type)) . ($ev->actor ? ' — ' . $ev->actor->name : ''),
                        'timestamp' => $ev->created_at->timezone(config('portal.display_timezone'))->format('d M Y H:i'),
                        'description' => $ev->description,
                    ]);
                @endphp
                <x-status-timeline :events="$events" />
            </section>
        </div>
    </div>
</div>
@endsection
