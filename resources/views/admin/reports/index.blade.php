@extends('layouts.admin')

@section('title', 'Reports & Exports')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[var(--color-ink)]">GRM Performance &amp; Central Register Exports</h1>
            <p class="text-sm text-[var(--color-ink-muted)]">Aggregated operational metrics and controlled evidence exports.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-button variant="secondary" size="sm" :href="route('admin.reports.export-csv')">Export CSV (Anonymised)</x-button>
            <x-button variant="secondary" size="sm" :href="route('admin.reports.print')" target="_blank">Printable Register (PDF)</x-button>
            @if (auth()->user()?->hasPermission('grm.export_pii'))
                <x-button size="sm" :href="route('admin.reports.export-csv', ['include_pii' => 1])">Export Full Verification CSV (With Contacts)</x-button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4">
            <p class="text-xs font-semibold text-[var(--color-ink-muted)]">Total Received</p>
            <p class="mt-1 text-2xl font-bold">{{ $total }}</p>
        </div>
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4">
            <p class="text-xs font-semibold text-[var(--color-ink-muted)]">Untriaged</p>
            <p class="mt-1 text-2xl font-bold">{{ $untriaged }}</p>
        </div>
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4">
            <p class="text-xs font-semibold text-[var(--color-ink-muted)]">Addressed by MDA</p>
            <p class="mt-1 text-2xl font-bold text-[var(--color-success)]">{{ $addressed }}</p>
        </div>
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4">
            <p class="text-xs font-semibold text-[var(--color-ink-muted)]">Closed</p>
            <p class="mt-1 text-2xl font-bold">{{ $closed }}</p>
        </div>
        <div class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-4">
            <p class="text-xs font-semibold text-[var(--color-error)]">Overdue</p>
            <p class="mt-1 text-2xl font-bold text-[var(--color-error)]">{{ $overdue }}</p>
        </div>
    </div>

    <div class="space-y-2">
        <h2 class="text-lg font-bold text-[var(--color-ink)]">Case Volume by Configured MDA</h2>
        <x-data-table caption="MDA grievance breakdown">
            <x-slot:head>
                <tr>
                    <th scope="col" class="px-4 py-3 text-xs">MDA</th>
                    <th scope="col" class="px-4 py-3 text-xs">GRM Operational</th>
                    <th scope="col" class="px-4 py-3 text-xs">Assigned Cases</th>
                    <th scope="col" class="px-4 py-3 text-xs">Addressed</th>
                    <th scope="col" class="px-4 py-3 text-xs">Overdue</th>
                </tr>
            </x-slot:head>
            @foreach ($byMda as $row)
                <tr>
                    <td class="px-4 py-3 text-sm font-semibold">
                        {{ $row['mda']->name }}
                        @if ($row['mda']->is_demo_record)
                            <x-badge tone="warning">DEMO</x-badge>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs">{{ $row['mda']->is_grm_operational ? 'Yes' : 'No' }}</td>
                    <td class="px-4 py-3 text-sm">{{ $row['total'] }}</td>
                    <td class="px-4 py-3 text-sm">{{ $row['addressed'] }}</td>
                    <td class="px-4 py-3 text-sm {{ $row['overdue'] > 0 ? 'text-[var(--color-error)] font-bold' : '' }}">{{ $row['overdue'] }}</td>
                </tr>
            @endforeach
        </x-data-table>
    </div>
</div>
@endsection
