@extends('layouts.public')

@section('title', 'Privacy Notice — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Privacy Notice'],
    ]" />

    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 sm:p-8 space-y-4">
        <h1 class="text-3xl font-bold text-[var(--color-ink)]">Privacy Notice (NDPA 2023 Framework)</h1>
        <x-alert type="warning" title="Draft Policy Placeholder">
            The final text of this Privacy Notice, including the named Data Controller, lawful basis, retention periods and Data Protection Officer contact, must be formally approved by {{ config('portal.state_name') }} legal/data protection personnel before production go-live.
        </x-alert>
        <p class="text-sm text-[var(--color-ink)] leading-relaxed">
            Personal data submitted through the Central Grievance Redress Mechanism (name, contact details, issue narrative and attachments) is collected solely to acknowledge, route, investigate and resolve your service-delivery concern in line with the Nigeria Data Protection Act 2023. Access is restricted to authorised Secretariat and responsible MDA staff, and all access is audit-logged.
        </p>
    </div>
</div>
@endsection
