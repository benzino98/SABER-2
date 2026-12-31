@extends('layouts.public')

@section('title', config('portal.portal_name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-8">
        <h1 class="text-3xl font-bold text-[var(--color-ink)]">{{ config('portal.portal_name') }}</h1>
        <p class="mt-2 text-base text-[var(--color-ink-muted)]">
            Foundation initialized. Public EoDB Portal and Central GRM modules are being assembled.
        </p>
    </div>
</div>
@endsection
