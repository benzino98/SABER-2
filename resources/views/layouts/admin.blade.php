<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Back Office') — {{ config('portal.portal_name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[var(--color-canvas)] text-[var(--color-ink)]">
    <a href="#admin-main" class="skip-link">Skip to main content</a>

    <header class="bg-[var(--color-ink)] text-white border-b border-white/15">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-base tracking-tight">
                    EoDB &amp; Central GRM Back Office
                </a>
                @if (auth()->user()?->mda)
                    <span class="px-2 py-0.5 rounded bg-white/15 text-xs font-medium">
                        {{ auth()->user()->mda->acronym ?? auth()->user()->mda->name }}
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-4 text-xs sm:text-sm">
                <a href="{{ route('home') }}" class="text-white/80 hover:text-white underline underline-offset-4">Public Portal</a>
                <span class="text-white/75">{{ auth()->user()?->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1 rounded border border-white/25 hover:bg-white/10 text-xs font-semibold">
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <aside aria-label="Back office navigation" class="lg:col-span-3">
            <nav class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-3 space-y-1 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                    Dashboard
                </a>

                @if (auth()->user()?->hasAnyRole(['super_admin', 'secretariat_admin', 'central_grm_manager', 'mda_grm_supervisor', 'mda_grm_officer', 'me_officer', 'independent_verifier']))
                    <a href="{{ route('admin.grievances.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.grievances.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                        Grievance Register &amp; Queues
                    </a>
                @endif

                @if (auth()->user()?->hasPermission('reports.view'))
                    <a href="{{ route('admin.reports.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.reports.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                        Reports &amp; Exports
                    </a>
                @endif

                @if (auth()->user()?->hasPermission('cms.view') || auth()->user()?->hasPermission('cms.edit'))
                    <div class="pt-3 mt-2 border-t border-[var(--color-border)]">
                        <p class="px-3 pb-1 text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-muted)]">Content (CMS)</p>
                        <a href="{{ route('admin.services.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.services.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                            Services &amp; Procedures
                        </a>
                        <a href="{{ route('admin.news.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.news.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                            News &amp; Notices
                        </a>
                        <a href="{{ route('admin.faqs.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.faqs.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                            FAQs
                        </a>
                    </div>
                @endif

                @if (auth()->user()?->hasPermission('documents.upload') || auth()->user()?->hasPermission('documents.edit') || auth()->user()?->hasPermission('documents.view_unpublished') || auth()->user()?->hasPermission('document_categories.manage') || auth()->user()?->hasPermission('document_settings.manage'))
                    <div class="pt-3 mt-2 border-t border-[var(--color-border)]">
                        <p class="px-3 pb-1 text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-muted)]">Document Library</p>
                        @if (auth()->user()?->hasPermission('documents.upload') || auth()->user()?->hasPermission('documents.edit') || auth()->user()?->hasPermission('documents.view_unpublished'))
                            <a href="{{ route('admin.documents.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.documents.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                                Manage Documents
                            </a>
                        @endif
                        @if (auth()->user()?->hasPermission('document_categories.manage'))
                            <a href="{{ route('admin.document-categories.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.document-categories.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                                Document Categories
                            </a>
                        @endif
                        @if (auth()->user()?->hasPermission('document_settings.manage'))
                            <a href="{{ route('admin.document-settings.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.document-settings.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                                Library Settings
                            </a>
                        @endif
                    </div>
                @endif

                @if (auth()->user()?->hasAnyRole(['super_admin', 'secretariat_admin', 'central_grm_manager']))
                    <div class="pt-3 mt-2 border-t border-[var(--color-border)]">
                        <p class="px-3 pb-1 text-xs font-semibold uppercase tracking-wider text-[var(--color-ink-muted)]">Administration</p>
                        @if (auth()->user()?->hasPermission('mdas.view'))
                            <a href="{{ route('admin.mdas.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.mdas.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                                MDAs &amp; Routing
                            </a>
                        @endif
                        @if (auth()->user()?->hasPermission('sla.manage'))
                            <a href="{{ route('admin.sla-policies.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.sla-policies.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                                SLA Policies
                            </a>
                        @endif
                        @if (auth()->user()?->hasPermission('users.manage'))
                            <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.users.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                                Users &amp; Roles
                            </a>
                        @endif
                        @if (auth()->user()?->hasPermission('audit.view'))
                            <a href="{{ route('admin.audit-logs.index') }}" class="block px-3 py-2 rounded font-medium {{ request()->routeIs('admin.audit-logs.*') ? 'bg-[var(--color-primary-soft)] text-[var(--color-primary)] font-semibold' : 'hover:bg-[var(--color-canvas)]' }}">
                                Audit Logs
                            </a>
                        @endif
                    </div>
                @endif
            </nav>
        </aside>

        <main id="admin-main" class="lg:col-span-9 space-y-6">
            @if (session('status'))
                <x-alert type="success">{{ session('status') }}</x-alert>
            @endif
            @if (session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
