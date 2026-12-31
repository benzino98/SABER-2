@extends('layouts.admin')

@section('title', 'Manage Services & Procedures')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[var(--color-ink)]">Services &amp; Procedures (CMS)</h1>
            <p class="text-sm text-[var(--color-ink-muted)]">Draft, review, approve and publish plain-language service profiles.</p>
        </div>
        @can('create', App\Models\Service::class)
            <x-button :href="route('admin.services.create')">New Service Profile</x-button>
        @endcan
    </div>

    <x-data-table caption="Service profiles">
        <x-slot:head>
            <tr>
                <th scope="col" class="px-4 py-3 text-xs">Service Title</th>
                <th scope="col" class="px-4 py-3 text-xs">Category</th>
                <th scope="col" class="px-4 py-3 text-xs">Lead MDA</th>
                <th scope="col" class="px-4 py-3 text-xs">Status</th>
                <th scope="col" class="px-4 py-3 text-xs text-right">Actions</th>
            </tr>
        </x-slot:head>
        @forelse ($services as $service)
            <tr>
                <td class="px-4 py-3 text-sm font-semibold text-[var(--color-ink)]">{{ $service->title }}</td>
                <td class="px-4 py-3 text-xs text-[var(--color-ink-muted)]">{{ $service->category?->name }}</td>
                <td class="px-4 py-3 text-xs text-[var(--color-ink-muted)]">{{ $service->leadMda?->acronym ?? $service->leadMda?->name }}</td>
                <td class="px-4 py-3 text-xs">
                    <x-badge :tone="$service->status?->badgeTone() ?? 'neutral'">{{ $service->status?->label() }}</x-badge>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    @can('update', $service)
                        <x-button variant="secondary" size="sm" :href="route('admin.services.edit', $service)">Edit</x-button>
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-sm text-[var(--color-ink-muted)]">No services found.</td>
            </tr>
        @endforelse
    </x-data-table>

    <x-pagination :paginator="$services" />
</div>
@endsection
