@extends('layouts.admin')

@section('title', 'Grievance Register & Work Queues')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-[var(--color-ink)]">Grievance Register &amp; Work Queues</h1>
        <p class="text-sm text-[var(--color-ink-muted)]">
            Operational queue of grievances within your authorised scope. All times in {{ config('portal.display_timezone') }}.
        </p>
    </div>

    <form method="GET" action="{{ route('admin.grievances.index') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-3">
            <label for="q" class="block text-xs font-semibold mb-1">Reference Number</label>
            <input id="q" name="q" type="text" value="{{ request('q') }}" placeholder="GRM-..." class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white font-mono">
        </div>
        <div class="lg:col-span-3">
            <label for="status" class="block text-xs font-semibold mb-1">Status</label>
            <select id="status" name="status" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                <option value="">All statuses</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-3">
            <label for="mda" class="block text-xs font-semibold mb-1">Lead MDA</label>
            <select id="mda" name="mda" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                <option value="">All authorised MDAs</option>
                @foreach ($mdas as $mda)
                    <option value="{{ $mda->id }}" @selected((string) request('mda') === (string) $mda->id)>{{ $mda->acronym ?? $mda->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-3 flex flex-wrap gap-2 items-center">
            <label class="flex items-center gap-1.5 text-xs">
                <input type="checkbox" name="overdue" value="1" @checked(request()->boolean('overdue'))>
                <span>Overdue only</span>
            </label>
            <label class="flex items-center gap-1.5 text-xs">
                <input type="checkbox" name="untriaged" value="1" @checked(request()->boolean('untriaged'))>
                <span>Untriaged</span>
            </label>
            <x-button type="submit" size="sm">Filter</x-button>
        </div>
    </form>

    <x-data-table caption="Grievance work queue">
        <x-slot:head>
            <tr>
                <th scope="col" class="px-4 py-3 text-xs">Reference</th>
                <th scope="col" class="px-4 py-3 text-xs">Category &amp; Issue</th>
                <th scope="col" class="px-4 py-3 text-xs">Lead MDA</th>
                <th scope="col" class="px-4 py-3 text-xs">Received</th>
                <th scope="col" class="px-4 py-3 text-xs">SLA Due</th>
                <th scope="col" class="px-4 py-3 text-xs">Status</th>
                <th scope="col" class="px-4 py-3 text-xs text-right">Action</th>
            </tr>
        </x-slot:head>
        @forelse ($grievances as $g)
            <tr>
                <td class="px-4 py-3 text-xs font-mono font-bold whitespace-nowrap">
                    <a href="{{ route('admin.grievances.show', $g) }}" class="text-[var(--color-primary)] hover:underline">
                        {{ $g->reference_number }}
                    </a>
                    @if ($g->is_sensitive)
                        <div class="mt-1"><x-badge tone="error">Restricted</x-badge></div>
                    @endif
                </td>
                <td class="px-4 py-3 text-xs max-w-xs">
                    <p class="font-semibold text-[var(--color-ink)]">{{ $g->category?->name }}</p>
                    <p class="text-[var(--color-ink-muted)] line-clamp-2 mt-0.5">{{ $g->issue_description }}</p>
                </td>
                <td class="px-4 py-3 text-xs text-[var(--color-ink)]">
                    {{ $g->leadMda?->acronym ?? $g->leadMda?->name ?? 'Untriaged' }}
                </td>
                <td class="px-4 py-3 text-xs whitespace-nowrap text-[var(--color-ink-muted)]">
                    {{ $g->received_at->timezone(config('portal.display_timezone'))->format('d M Y H:i') }}
                </td>
                <td class="px-4 py-3 text-xs whitespace-nowrap">
                    @if ($g->isOverdue())
                        <x-badge tone="error">Overdue</x-badge>
                    @elseif ($g->due_at)
                        {{ $g->due_at->timezone(config('portal.display_timezone'))->format('d M Y') }}
                    @else
                        —
                    @endif
                </td>
                <td class="px-4 py-3 text-xs whitespace-nowrap">
                    <x-badge :tone="$g->status->badgeTone()">{{ $g->status->label() }}</x-badge>
                </td>
                <td class="px-4 py-3 text-right whitespace-nowrap">
                    <x-button variant="secondary" size="sm" :href="route('admin.grievances.show', $g)">Open</x-button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-sm text-[var(--color-ink-muted)]">
                    No grievances match your current filter or MDA scope.
                </td>
            </tr>
        @endforelse
    </x-data-table>

    <x-pagination :paginator="$grievances" />
</div>
@endsection
