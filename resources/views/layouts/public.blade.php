<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('portal.portal_name'))</title>
    <meta name="description" content="@yield('meta_description', 'Official Plateau State Ease of Doing Business Portal and Central Grievance Redress Mechanism.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[var(--color-canvas)] text-[var(--color-ink)]">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    @if (config('portal.demo_banner_enabled'))
        <div class="bg-[var(--color-accent-soft)] border-b border-[var(--color-accent)]/40 text-xs text-[var(--color-ink)] py-1.5 px-4">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
                <span>
                    <strong>Local Development Preview:</strong> Placeholder demo data is clearly labelled <code>[DEMO]</code>. Official Plateau State content, fees, SLAs and contacts must be confirmed before production.
                </span>
            </div>
        </div>
    @endif

    <header class="bg-[var(--color-ink)] text-white" x-data="{ mobileOpen: false }">
        <div class="border-b border-white/15">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 focus-visible:outline-white">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded bg-[var(--color-primary)] font-bold text-sm tracking-wide border border-white/20" aria-hidden="true">
                        PS
                    </span>
                    <div>
                        <span class="block text-base sm:text-lg font-bold leading-tight">
                            {{ config('portal.portal_name') }}
                        </span>
                        <span class="block text-xs text-white/75">
                            Supported by {{ config('portal.programme_name') }}
                        </span>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-4 text-xs">
                    <a href="{{ route('contact') }}" class="text-white/85 hover:text-white underline-offset-4 hover:underline">Contact</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded bg-white/10 hover:bg-white/20 font-semibold">
                            Staff Back Office
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-white/85 hover:text-white underline-offset-4 hover:underline">Staff Sign In</a>
                    @endauth
                </div>

                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="mobile-nav"
                    class="md:hidden inline-flex items-center justify-center p-2 rounded border border-white/25 text-white hover:bg-white/10"
                >
                    <span class="sr-only">Toggle navigation menu</span>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <nav aria-label="Primary" class="bg-[var(--color-primary)] hidden md:block">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center gap-1 text-sm font-medium">
                <a href="{{ route('home') }}" class="px-3 py-3 hover:bg-[var(--color-primary-hover)] {{ request()->routeIs('home') ? 'bg-[var(--color-primary-hover)] underline underline-offset-4' : '' }}">Home</a>
                <a href="{{ route('services.index') }}" class="px-3 py-3 hover:bg-[var(--color-primary-hover)] {{ request()->routeIs('services.*') ? 'bg-[var(--color-primary-hover)] underline underline-offset-4' : '' }}">Services &amp; Procedures</a>
                <a href="{{ route('documents.index') }}" class="px-3 py-3 hover:bg-[var(--color-primary-hover)] {{ request()->routeIs('documents.*') ? 'bg-[var(--color-primary-hover)] underline underline-offset-4' : '' }}">Document Library</a>
                <a href="{{ route('grm.landing') }}" class="px-3 py-3 hover:bg-[var(--color-primary-hover)] {{ request()->routeIs('grm.*') ? 'bg-[var(--color-primary-hover)] underline underline-offset-4' : '' }}">Grievance Redress (GRM)</a>
                <a href="{{ route('news.index') }}" class="px-3 py-3 hover:bg-[var(--color-primary-hover)] {{ request()->routeIs('news.*') ? 'bg-[var(--color-primary-hover)] underline underline-offset-4' : '' }}">Notices &amp; News</a>
                <a href="{{ route('faqs.index') }}" class="px-3 py-3 hover:bg-[var(--color-primary-hover)] {{ request()->routeIs('faqs.*') ? 'bg-[var(--color-primary-hover)] underline underline-offset-4' : '' }}">FAQs</a>
                <a href="{{ route('about') }}" class="px-3 py-3 hover:bg-[var(--color-primary-hover)] {{ request()->routeIs('about') ? 'bg-[var(--color-primary-hover)] underline underline-offset-4' : '' }}">About SABER</a>
            </div>
        </nav>

        <nav id="mobile-nav" aria-label="Mobile" x-show="mobileOpen" x-cloak class="md:hidden bg-[var(--color-primary)] border-t border-white/15 px-4 py-3 space-y-1 text-sm">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded hover:bg-[var(--color-primary-hover)]">Home</a>
            <a href="{{ route('services.index') }}" class="block px-3 py-2 rounded hover:bg-[var(--color-primary-hover)]">Services &amp; Procedures</a>
            <a href="{{ route('documents.index') }}" class="block px-3 py-2 rounded hover:bg-[var(--color-primary-hover)]">Document Library</a>
            <a href="{{ route('grm.landing') }}" class="block px-3 py-2 rounded hover:bg-[var(--color-primary-hover)]">Grievance Redress (GRM)</a>
            <a href="{{ route('news.index') }}" class="block px-3 py-2 rounded hover:bg-[var(--color-primary-hover)]">Notices &amp; News</a>
            <a href="{{ route('faqs.index') }}" class="block px-3 py-2 rounded hover:bg-[var(--color-primary-hover)]">FAQs</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded hover:bg-[var(--color-primary-hover)]">About &amp; SABER</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded hover:bg-[var(--color-primary-hover)]">Contact</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded bg-white/10 font-semibold">Staff Back Office</a>
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded hover:bg-[var(--color-primary-hover)]">Staff Sign In</a>
            @endauth
        </nav>
    </header>

    <main id="main-content" class="flex-1">
        @if (session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <x-alert type="success">{{ session('status') }}</x-alert>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-[var(--color-ink)] text-white/85 mt-14 border-t-4 border-[var(--color-accent)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-4 gap-8 text-sm">
            <div class="md:col-span-2 space-y-2">
                <h2 class="text-base font-bold text-white">{{ config('portal.portal_name') }}</h2>
                <p class="text-white/75 leading-relaxed max-w-lg">
                    Official government-to-business information and Central Grievance Redress Mechanism (GRM) for {{ config('portal.state_name') }}, aligned with {{ config('portal.programme_name') }}.
                </p>
            </div>
            <div>
                <h3 class="font-semibold text-white mb-2">Services &amp; GRM</h3>
                <ul class="space-y-1.5">
                    <li><a href="{{ route('services.index') }}" class="hover:text-white underline-offset-4 hover:underline">Find a Government Service</a></li>
                    <li><a href="{{ route('documents.index') }}" class="hover:text-white underline-offset-4 hover:underline">Document Library</a></li>
                    <li><a href="{{ route('grm.create') }}" class="hover:text-white underline-offset-4 hover:underline">Lodge a Complaint</a></li>
                    <li><a href="{{ route('grm.track') }}" class="hover:text-white underline-offset-4 hover:underline">Track a Complaint</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-white mb-2">Governance</h3>
                <ul class="space-y-1.5">
                    <li><a href="{{ route('about') }}" class="hover:text-white underline-offset-4 hover:underline">About the Portal</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white underline-offset-4 hover:underline">Privacy Notice</a></li>
                    <li><a href="{{ route('accessibility') }}" class="hover:text-white underline-offset-4 hover:underline">Accessibility Statement</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white underline-offset-4 hover:underline">Contact Secretariat</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/15 py-4 px-4 sm:px-6 lg:px-8 text-xs text-white/65">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
                <span>&copy; {{ date('Y') }} {{ config('portal.state_name') }} Government. All times displayed in {{ config('portal.display_timezone') }}.</span>
                <span>WCAG 2.2 AA Target</span>
            </div>
        </div>
    </footer>
</body>
</html>
