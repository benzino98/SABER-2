@extends('layouts.public')

@section('title', $service->title . ' — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Services & Procedures', 'url' => route('services.index')],
        ['label' => $service->title],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 space-y-8">
            <header class="border-b border-[var(--color-border)] pb-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-[var(--color-primary)]">
                    {{ $service->category?->name }}
                </p>
                <h1 class="mt-1 text-3xl font-bold text-[var(--color-ink)]">{{ $service->title }}</h1>
                <p class="mt-3 text-base text-[var(--color-ink-muted)] leading-relaxed">{{ $service->summary }}</p>

                <div class="mt-4 flex flex-wrap gap-4 text-xs text-[var(--color-ink-muted)]">
                    <span><strong>Responsible MDA:</strong> {{ $service->leadMda?->name }}</span>
                    @if ($service->updated_at)
                        <span><strong>Last Updated:</strong> {{ $service->updated_at->timezone(config('portal.display_timezone'))->format('d M Y') }}</span>
                    @endif
                    @if ($service->dli_tag)
                        <span><strong>Programme Reference:</strong> {{ $service->dli_tag }}</span>
                    @endif
                </div>
            </header>

            @if ($service->eligibility)
                <section>
                    <h2 class="text-xl font-bold text-[var(--color-ink)]">Who Can Apply / Eligibility</h2>
                    <p class="mt-2 text-sm text-[var(--color-ink)] leading-relaxed">{{ $service->eligibility }}</p>
                </section>
            @endif

            <section>
                <h2 class="text-xl font-bold text-[var(--color-ink)]">Step-by-Step Procedure</h2>
                @if ($service->steps->isEmpty())
                    <p class="mt-2 text-sm text-[var(--color-ink-muted)]">Detailed steps are pending MDA confirmation.</p>
                @else
                    <ol class="mt-4 space-y-4">
                        @foreach ($service->steps as $step)
                            <li class="flex gap-4 bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4">
                                <span class="shrink-0 h-7 w-7 rounded-full bg-[var(--color-primary)] text-white text-xs font-bold flex items-center justify-center">
                                    {{ $step->step_number }}
                                </span>
                                <div>
                                    <h3 class="text-sm font-bold text-[var(--color-ink)]">{{ $step->title }}</h3>
                                    @if ($step->description)
                                        <p class="mt-1 text-sm text-[var(--color-ink-muted)] leading-relaxed">{{ $step->description }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>

            <section>
                <h2 class="text-xl font-bold text-[var(--color-ink)]">Required Documents</h2>
                @if ($service->requirements->isEmpty())
                    <p class="mt-2 text-sm text-[var(--color-ink-muted)]">Document checklist is pending MDA confirmation.</p>
                @else
                    <ul class="mt-3 divide-y divide-[var(--color-border)] bg-[var(--color-surface)] border border-[var(--color-border)] rounded">
                        @foreach ($service->requirements as $req)
                            <li class="px-4 py-3 flex items-start justify-between gap-4 text-sm">
                                <div>
                                    <span class="font-semibold text-[var(--color-ink)]">{{ $req->name }}</span>
                                    @if ($req->description)
                                        <p class="text-xs text-[var(--color-ink-muted)] mt-0.5">{{ $req->description }}</p>
                                    @endif
                                </div>
                                <x-badge :tone="$req->is_mandatory ? 'info' : 'neutral'">
                                    {{ $req->is_mandatory ? 'Mandatory' : 'If applicable' }}
                                </x-badge>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section>
                <h2 class="text-xl font-bold text-[var(--color-ink)]">Official Fees &amp; Payment Channels</h2>
                @if ($service->fees->isEmpty())
                    <p class="mt-2 text-sm text-[var(--color-ink-muted)]">Official fee schedule is pending verification by the responsible MDA.</p>
                @else
                    <x-data-table caption="Official fees" class="mt-3">
                        <x-slot:head>
                            <tr>
                                <th scope="col" class="px-4 py-2.5 text-xs">Fee Item</th>
                                <th scope="col" class="px-4 py-2.5 text-xs">Amount</th>
                                <th scope="col" class="px-4 py-2.5 text-xs">Unit / Basis</th>
                                <th scope="col" class="px-4 py-2.5 text-xs">Payment Channel</th>
                            </tr>
                        </x-slot:head>
                        @foreach ($service->fees as $fee)
                            <tr>
                                <td class="px-4 py-3 text-sm font-medium text-[var(--color-ink)]">{{ $fee->name }}</td>
                                <td class="px-4 py-3 text-sm whitespace-nowrap">
                                    {{ $fee->amount !== null ? $fee->currency . ' ' . number_format((float) $fee->amount, 2) : 'Pending official schedule' }}
                                </td>
                                <td class="px-4 py-3 text-xs text-[var(--color-ink-muted)]">{{ $fee->unit ?? '—' }}</td>
                                <td class="px-4 py-3 text-xs text-[var(--color-ink-muted)]">{{ $fee->payment_channel ?? $service->payment_method ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </x-data-table>
                @endif
            </section>

            @if ($service->legalReferences->isNotEmpty())
                <section>
                    <h2 class="text-xl font-bold text-[var(--color-ink)]">Legal &amp; Regulatory Basis</h2>
                    <ul class="mt-3 space-y-2 text-sm list-disc pl-5">
                        @foreach ($service->legalReferences as $ref)
                            <li>
                                <span class="font-medium">{{ $ref->title }}</span>
                                @if ($ref->section_reference)
                                    <span class="text-[var(--color-ink-muted)]">({{ $ref->section_reference }})</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 space-y-4">
                <h2 class="text-base font-bold text-[var(--color-ink)]">Service Summary</h2>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Responsible MDA</dt>
                        <dd class="font-medium text-[var(--color-ink)]">{{ $service->leadMda?->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Expected Turnaround / SLA</dt>
                        <dd class="font-medium text-[var(--color-ink)]">
                            @if ($service->sla && $service->sla->turnaround_value && $service->sla->is_signed)
                                {{ $service->sla->turnaround_value }} {{ str_replace('_', ' ', $service->sla->turnaround_unit) }}
                            @else
                                Pending signed MDA SLA
                            @endif
                        </dd>
                    </div>
                    @if ($service->office_address || $service->leadMda?->address)
                        <div>
                            <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Office Location</dt>
                            <dd class="text-[var(--color-ink)]">{{ $service->office_address ?? $service->leadMda?->address }}</dd>
                        </div>
                    @endif
                    @if ($service->contact_phone || $service->leadMda?->phone)
                        <div>
                            <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Telephone</dt>
                            <dd class="text-[var(--color-ink)]">{{ $service->contact_phone ?? $service->leadMda?->phone }}</dd>
                        </div>
                    @endif
                    @if ($service->contact_email || $service->leadMda?->email)
                        <div>
                            <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Email</dt>
                            <dd class="text-[var(--color-ink)]">{{ $service->contact_email ?? $service->leadMda?->email }}</dd>
                        </div>
                    @endif
                    @if ($service->opening_hours || $service->leadMda?->office_hours)
                        <div>
                            <dt class="text-xs font-semibold text-[var(--color-ink-muted)]">Opening Hours</dt>
                            <dd class="text-[var(--color-ink)]">{{ $service->opening_hours ?? $service->leadMda?->office_hours }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($service->online_application_url)
                    <x-button :href="$service->online_application_url" class="w-full" target="_blank" rel="noopener">
                        Go to Official Application Channel
                    </x-button>
                @endif
            </div>

            <div class="bg-[var(--color-warning-soft)] border border-[var(--color-accent)]/40 rounded p-5 space-y-3">
                <h2 class="text-base font-bold text-[var(--color-ink)]">Report a Problem with This Service</h2>
                <p class="text-xs text-[var(--color-ink)] leading-relaxed">
                    Facing an undue delay, unclear requirement, or unofficial payment demand? Lodge a formal grievance with the Central GRM.
                </p>
                <x-button :href="route('grm.create', ['service' => $service->id, 'mda' => $service->lead_mda_id])" class="w-full">
                    Report a Problem with This Service
                </x-button>
            </div>
        </aside>
    </div>
</div>
@endsection
