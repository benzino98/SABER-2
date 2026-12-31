@extends('layouts.public')

@section('title', 'About the Portal & SABER — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'About the Portal'],
    ]" />

    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 sm:p-8 space-y-4">
        <h1 class="text-3xl font-bold text-[var(--color-ink)]">About the {{ config('portal.portal_name') }}</h1>
        <p class="text-base text-[var(--color-ink)] leading-relaxed">
            This portal provides a single, authoritative destination for businesses, investors and citizens in {{ config('portal.state_name') }} to find official government-to-business procedures, approved fees, Service Level Agreements (SLAs), reform publications and to lodge or track service-delivery grievances.
        </p>
        <h2 class="text-xl font-bold text-[var(--color-ink)] pt-2">About the SABER Programme Context</h2>
        <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">
            The State Action on Business Enabling Reforms (SABER) programme supports Nigerian states in strengthening land administration, fibre-optic infrastructure investment, investment promotion and public-private partnership functions, and the efficiency and transparency of government-to-business services. On this portal, information is organised around practical business tasks so visitors do not need to know internal programme codes.
        </p>
    </div>
</div>
@endsection
