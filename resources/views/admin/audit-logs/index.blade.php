@extends('layouts.admin')

@section('title', 'Audit Logs')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-[var(--color-ink)]">System Audit Logs</h1>

    <x-data-table caption="Audit trail">
        <x-slot:head>
            <tr>
                <th scope="col" class="px-4 py-3 text-xs">Timestamp ({{ config('portal.display_timezone') }})</th>
                <th scope="col" class="px-4 py-3 text-xs">Actor</th>
                <th scope="col" class="px-4 py-3 text-xs">Action</th>
                <th scope="col" class="px-4 py-3 text-xs">Record</th>
                <th scope="col" class="px-4 py-3 text-xs">IP</th>
            </tr>
        </x-slot:head>
        @foreach ($logs as $log)
            <tr>
                <td class="px-4 py-3 text-xs whitespace-nowrap">{{ $log->created_at->timezone(config('portal.display_timezone'))->format('d M Y H:i:s') }}</td>
                <td class="px-4 py-3 text-xs">{{ $log->user?->name ?? 'System' }}</td>
                <td class="px-4 py-3 text-xs font-mono">{{ $log->action }}</td>
                <td class="px-4 py-3 text-xs">{{ $log->auditable_type ? class_basename($log->auditable_type) . ' #' . $log->auditable_id : '—' }}</td>
                <td class="px-4 py-3 text-xs font-mono">{{ $log->ip_address ?? '—' }}</td>
            </tr>
        @endforeach
    </x-data-table>
    <x-pagination :paginator="$logs" />
</div>
@endsection
