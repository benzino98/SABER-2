@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6">
        <h1 class="text-2xl font-bold text-[var(--color-ink)]">Back Office Overview</h1>
        <p class="mt-1 text-sm text-[var(--color-ink-muted)]">
            Signed in as <strong>{{ $user->name }}</strong>
            @if ($user->roles->isNotEmpty())
                ({{ $user->roles->pluck('label')->implode(', ') }})
            @endif
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-muted)]">Published Services</p>
            <p class="mt-2 text-3xl font-bold text-[var(--color-ink)]">{{ $publishedServicesCount }}</p>
        </div>
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-muted)]">Published Documents</p>
            <p class="mt-2 text-3xl font-bold text-[var(--color-ink)]">{{ $publishedDocumentsCount }}</p>
        </div>
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-muted)]">Operational GRM MDAs</p>
            <p class="mt-2 text-3xl font-bold text-[var(--color-ink)]">{{ $operationalMdasCount }}</p>
        </div>
    </div>

    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6">
        <h2 class="text-lg font-bold text-[var(--color-ink)]">Unresolved State Policy Inputs (Pre-Production Checklist)</h2>
        <p class="mt-1 text-sm text-[var(--color-ink-muted)]">
            The following policy items must be formally confirmed by the Plateau State Secretariat before production launch:
        </p>
        <ul class="mt-4 space-y-2 text-sm list-disc pl-5 text-[var(--color-ink)]">
            @foreach (config('portal.unresolved_policy_items') as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
