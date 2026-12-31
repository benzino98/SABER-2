@extends('layouts.public')

@section('title', 'Government Services & Procedures — ' . config('portal.portal_name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <x-breadcrumbs :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Services & Procedures'],
    ]" />

    <div class="max-w-3xl">
        <h1 class="text-3xl font-bold text-[var(--color-ink)]">Government Services &amp; Procedures</h1>
        <p class="mt-2 text-sm sm:text-base text-[var(--color-ink-muted)]">
            Search official procedures, required documents, approved fees, turnaround times and responsible MDAs.
        </p>
    </div>

    <form method="GET" action="{{ route('services.index') }}" class="mt-6 bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4 grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <div class="md:col-span-5">
            <label for="q" class="block text-xs font-semibold text-[var(--color-ink)] mb-1">Keyword or service name</label>
            <input id="q" name="q" type="search" value="{{ $searchQuery }}" placeholder="e.g. building permit, Certificate of Occupancy" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
        </div>
        <div class="md:col-span-3">
            <label for="category" class="block text-xs font-semibold text-[var(--color-ink)] mb-1">Topic / Category</label>
            <select id="category" name="category" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                <option value="">All topics</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected($selectedCategory === $cat->slug)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label for="mda" class="block text-xs font-semibold text-[var(--color-ink)] mb-1">Responsible MDA</label>
            <select id="mda" name="mda" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                <option value="">All MDAs</option>
                @foreach ($mdas as $mda)
                    <option value="{{ $mda->id }}" @selected((string) $selectedMda === (string) $mda->id)>{{ $mda->acronym ?? $mda->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2 flex gap-2">
            <x-button type="submit" class="w-full">Filter</x-button>
        </div>
    </form>

    <div class="mt-6">
        @if ($services->isEmpty())
            <x-empty-state
                title="No matching services found"
                description="Try broadening your search terms, clearing filters, or contact the Secretariat / GRM help desk for guidance."
            >
                <x-slot:action>
                    <div class="flex flex-wrap justify-center gap-3">
                        <x-button variant="secondary" :href="route('services.index')">Reset Filters</x-button>
                        <x-button :href="route('grm.create')">Lodge a Service Inquiry / Complaint</x-button>
                    </div>
                </x-slot:action>
            </x-empty-state>
        @else
            <div class="space-y-4">
                @foreach ($services as $service)
                    <article class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div class="space-y-1.5 max-w-3xl">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-[var(--color-ink-muted)]">
                                <span class="font-semibold text-[var(--color-primary)]">{{ $service->category?->name }}</span>
                                <span>&middot;</span>
                                <span>{{ $service->leadMda?->name }}</span>
                            </div>
                            <h2 class="text-lg font-bold text-[var(--color-ink)]">
                                <a href="{{ route('services.show', $service->slug) }}" class="hover:text-[var(--color-primary)] hover:underline">
                                    {{ $service->title }}
                                </a>
                            </h2>
                            <p class="text-sm text-[var(--color-ink-muted)] leading-relaxed">{{ $service->summary }}</p>
                        </div>
                        <div class="shrink-0">
                            <x-button variant="secondary" size="sm" :href="route('services.show', $service->slug)">
                                View Procedure
                            </x-button>
                        </div>
                    </article>
                @endforeach
            </div>

            <x-pagination :paginator="$services" />
        @endif
    </div>
</div>
@endsection
