@extends('layouts.public')

@section('title', 'Contact Secretariat & MDAs — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Contact'],
    ]" />

    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 space-y-3">
        <h1 class="text-3xl font-bold text-[var(--color-ink)]">Secretariat &amp; Participating MDA Contacts</h1>
        <p class="text-sm text-[var(--color-ink-muted)]">
            Official Secretariat contact details must be confirmed and maintained by the designated content owner.
        </p>
        <div class="text-sm pt-2">
            <p><strong>Coordinating Office:</strong> {{ config('portal.secretariat_name') }}</p>
            <p class="text-[var(--color-ink-muted)]">Official Secretariat phone, email and physical desk address: <em>Pending formal Secretariat confirmation before production launch.</em></p>
        </div>
    </div>

    <h2 class="text-xl font-bold text-[var(--color-ink)]">Participating MDAs</h2>
    @if ($mdas->isEmpty())
        <x-empty-state title="No MDAs configured" description="Configured participating MDAs will appear here." />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($mdas as $mda)
                <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 space-y-1.5 text-sm">
                    <h3 class="font-bold text-[var(--color-ink)]">{{ $mda->name }}</h3>
                    @if ($mda->address)
                        <p class="text-xs text-[var(--color-ink-muted)]">{{ $mda->address }}</p>
                    @endif
                    @if ($mda->phone)
                        <p class="text-xs"><strong>Phone:</strong> {{ $mda->phone }}</p>
                    @endif
                    @if ($mda->email)
                        <p class="text-xs"><strong>Email:</strong> {{ $mda->email }}</p>
                    @endif
                    @if ($mda->office_hours)
                        <p class="text-xs"><strong>Hours:</strong> {{ $mda->office_hours }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
