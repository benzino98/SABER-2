@extends('layouts.public')

@section('title', config('portal.portal_name'))

@section('content')
{{-- Lead Section with Practical Service Search --}}
<section class="bg-[var(--color-ink)] text-white border-b-4 border-[var(--color-accent)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="max-w-3xl">
            <p class="text-xs font-semibold uppercase tracking-widest text-[var(--color-accent)]">
                {{ config('portal.state_name') }} Government Digital Service
            </p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-bold leading-tight text-white">
                Official business procedures, fees, publications and grievance redress
            </h1>
            <p class="mt-4 text-base sm:text-lg text-white/85 leading-relaxed">
                Find verified government-to-business requirements, download official reform documents, or raise and track a service-delivery complaint through one central state channel.
            </p>

            <form action="{{ route('services.index') }}" method="GET" class="mt-8 flex flex-col sm:flex-row gap-3" role="search" aria-label="Search government services">
                <label for="home-service-search" class="sr-only">Search services or procedures</label>
                <input
                    id="home-service-search"
                    name="q"
                    type="search"
                    placeholder="Search e.g. Certificate of Occupancy, building permit, Right-of-Way..."
                    class="flex-1 rounded px-4 py-3 text-sm sm:text-base bg-white text-[var(--color-ink)] placeholder:text-[var(--color-ink-muted)] border border-white/20"
                >
                <button type="submit" class="px-6 py-3 rounded bg-[var(--color-primary)] hover:bg-[var(--color-primary-hover)] text-white font-semibold text-sm sm:text-base border border-white/20">
                    Search Services
                </button>
            </form>
        </div>

        {{-- Immediate Priority Actions (PRD Section 6.3 & 11.4) --}}
        <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('services.index') }}" class="block bg-white/10 hover:bg-white/15 border border-white/20 rounded p-4 transition-colors">
                <span class="block text-sm font-bold text-white">Find a Government Service</span>
                <span class="block mt-1 text-xs text-white/75">Steps, requirements and responsible MDAs</span>
            </a>
            <a href="{{ route('documents.index') }}" class="block bg-white/10 hover:bg-white/15 border border-white/20 rounded p-4 transition-colors">
                <span class="block text-sm font-bold text-white">Document Library</span>
                <span class="block mt-1 text-xs text-white/75">Official action plans, SLAs, laws and guides</span>
            </a>
            <a href="{{ route('grm.create') }}" class="block bg-[var(--color-primary)] hover:bg-[var(--color-primary-hover)] border border-white/25 rounded p-4 transition-colors">
                <span class="block text-sm font-bold text-white">Lodge a Complaint</span>
                <span class="block mt-1 text-xs text-white/85">Submit a concern without creating an account</span>
            </a>
            <a href="{{ route('grm.track') }}" class="block bg-white/10 hover:bg-white/15 border border-white/20 rounded p-4 transition-colors">
                <span class="block text-sm font-bold text-white">Track a Complaint</span>
                <span class="block mt-1 text-xs text-white/75">Check case progress using your reference number</span>
            </a>
        </div>
    </div>
</section>

{{-- Popular Service Categories (Plain-Language Taxonomy) --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-wrap items-baseline justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-[var(--color-ink)]">Browse Services by Topic</h2>
            <p class="mt-1 text-sm text-[var(--color-ink-muted)]">Organised by business and investor tasks rather than internal programme codes.</p>
        </div>
        <a href="{{ route('services.index') }}" class="text-sm font-semibold text-[var(--color-primary)] hover:underline">
            View all services &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($categories as $category)
            <a href="{{ route('services.index', ['category' => $category->slug]) }}" class="block bg-[var(--color-surface)] border border-[var(--color-border)] hover:border-[var(--color-primary)] rounded p-5 transition-colors">
                <div class="flex items-baseline justify-between gap-2">
                    <h3 class="text-base font-bold text-[var(--color-primary)]">{{ $category->name }}</h3>
                    <span class="text-xs font-medium text-[var(--color-ink-muted)]">{{ $category->services_count }} {{ Str::plural('service', $category->services_count) }}</span>
                </div>
                @if ($category->description)
                    <p class="mt-2 text-sm text-[var(--color-ink-muted)] leading-relaxed">{{ $category->description }}</p>
                @endif
            </a>
        @empty
            <div class="md:col-span-3">
                <x-empty-state title="No service categories published yet" description="Categories will appear here once verified by the Secretariat." />
            </div>
        @endforelse
    </div>
</section>

{{-- Latest Notices & Featured Publications --}}
<section class="bg-[var(--color-surface)] border-y border-[var(--color-border)] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-5">
            <div class="flex items-baseline justify-between mb-4">
                <h2 class="text-xl font-bold text-[var(--color-ink)]">Official Notices &amp; Updates</h2>
                <a href="{{ route('news.index') }}" class="text-sm font-semibold text-[var(--color-primary)] hover:underline">All notices</a>
            </div>
            @if ($latestNotices->isEmpty())
                <x-empty-state title="No notices published" description="Approved fee or procedure notices will appear here." />
            @else
                <ul class="divide-y divide-[var(--color-border)] border-t border-b border-[var(--color-border)]">
                    @foreach ($latestNotices as $notice)
                        <li class="py-3.5">
                            <div class="flex items-center gap-2 text-xs text-[var(--color-ink-muted)]">
                                <time>{{ $notice->published_at?->format('d M Y') }}</time>
                                @if ($notice->mda)
                                    <span>&middot; {{ $notice->mda->acronym ?? $notice->mda->name }}</span>
                                @endif
                            </div>
                            <a href="{{ route('news.show', $notice->slug) }}" class="mt-1 block font-semibold text-sm text-[var(--color-primary)] hover:underline">
                                {{ $notice->title }}
                            </a>
                            <p class="mt-1 text-xs text-[var(--color-ink-muted)] line-clamp-2">{{ $notice->summary }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="lg:col-span-7">
            <div class="flex items-baseline justify-between mb-4">
                <h2 class="text-xl font-bold text-[var(--color-ink)]">Recent Documents &amp; Reform Resources</h2>
                <a href="{{ route('documents.index') }}" class="text-sm font-semibold text-[var(--color-primary)] hover:underline">Document library &rarr;</a>
            </div>
            @if ($featuredDocuments->isEmpty())
                <x-empty-state title="No documents published yet" description="Approved action plans, guidelines, reports and circulars will appear here." />
            @else
                <x-data-table caption="Recent documents">
                    <x-slot:head>
                        <tr>
                            <th scope="col" class="px-4 py-2.5 text-xs">Document</th>
                            <th scope="col" class="px-4 py-2.5 text-xs">Category</th>
                            <th scope="col" class="px-4 py-2.5 text-xs">MDA</th>
                            <th scope="col" class="px-4 py-2.5 text-xs">Date</th>
                            <th scope="col" class="px-4 py-2.5 text-xs">File</th>
                            <th scope="col" class="px-4 py-2.5 text-xs text-right">Action</th>
                        </tr>
                    </x-slot:head>
                    @foreach ($featuredDocuments as $doc)
                        <tr class="hover:bg-[var(--color-canvas)]/60">
                            <td class="px-4 py-3 align-top">
                                <a href="{{ route('documents.show', $doc->slug) }}" class="font-semibold text-[var(--color-primary)] hover:underline">
                                    {{ $doc->title }}
                                </a>
                                <p class="text-xs text-[var(--color-ink-muted)] mt-0.5 line-clamp-2">{{ $doc->description }}</p>
                            </td>
                            <td class="px-4 py-3 align-top text-xs text-[var(--color-ink)]">
                                {{ $doc->category?->name ?? '—' }}
                            </td>
                            <td class="px-4 py-3 align-top text-xs text-[var(--color-ink-muted)]">
                                {{ $doc->mda?->acronym ?? $doc->mda?->name ?? 'Secretariat' }}
                            </td>
                            <td class="px-4 py-3 align-top whitespace-nowrap text-xs text-[var(--color-ink-muted)]">
                                {{ $doc->publication_date ? $doc->publication_date->format('d M Y') : '—' }}
                            </td>
                            <td class="px-4 py-3 align-top whitespace-nowrap text-xs text-[var(--color-ink-muted)]">
                                {{ $doc->fileExtension() }} ({{ $doc->humanFileSize() }})
                            </td>
                            <td class="px-4 py-3 align-top whitespace-nowrap text-right">
                                <x-button variant="secondary" size="sm" :href="route('documents.download', $doc->slug)">
                                    Download
                                </x-button>
                            </td>
                        </tr>
                    @endforeach
                </x-data-table>
            @endif
        </div>
    </div>
</section>

{{-- Central GRM Explainer --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-bold text-[var(--color-ink)]">Central Grievance Redress Mechanism (GRM)</h2>
            <p class="mt-2 text-sm text-[var(--color-ink-muted)] leading-relaxed">
                Experiencing a delay, unclear procedure, or fee discrepancy with a participating state MDA? Submit your concern once through our central register. You will receive a unique tracking reference and updates as the responsible MDA addresses your case.
            </p>
            <ol class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-xs font-semibold text-[var(--color-ink)]">
                <li>1. Submit centrally</li>
                <li>2. Receive reference ID</li>
                <li>3. Routed to lead MDA</li>
                <li>4. Track &amp; receive response</li>
            </ol>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <x-button :href="route('grm.create')" size="lg">Lodge a Complaint</x-button>
            <x-button :href="route('grm.track')" variant="secondary" size="lg">Track a Complaint</x-button>
        </div>
    </div>
</section>
@endsection
