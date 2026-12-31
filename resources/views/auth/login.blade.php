@extends('layouts.public')

@section('title', 'Staff Sign In — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-[var(--color-ink)]">Staff Sign In</h1>
        <p class="mt-1 text-sm text-[var(--color-ink-muted)]">
            Authorised Secretariat, MDA GRM, and Content Governance personnel only.
        </p>

        @if ($errors->any())
            <x-alert type="error" class="mt-4">
                {{ $errors->first() }}
            </x-alert>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <x-form-field name="email" label="Official Email Address" :required="true">
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    autofocus
                    class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white"
                >
            </x-form-field>

            <x-form-field name="password" label="Password" :required="true">
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white"
                >
            </x-form-field>

            <div class="flex items-center gap-2">
                <input id="remember" name="remember" type="checkbox" value="1" class="rounded border-[var(--color-border)]">
                <label for="remember" class="text-sm text-[var(--color-ink)]">Keep me signed in on this device</label>
            </div>

            <div class="pt-2">
                <x-button type="submit" class="w-full">
                    Sign In
                </x-button>
            </div>
        </form>
    </div>
</div>
@endsection
