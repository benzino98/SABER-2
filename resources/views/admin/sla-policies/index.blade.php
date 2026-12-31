@extends('layouts.admin')

@section('title', 'SLA Policies')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-[var(--color-ink)]">Configurable SLA Policies</h1>

    <form method="POST" action="{{ route('admin.sla-policies.store') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        @csrf
        <x-form-field name="name" label="Policy Name" :required="true">
            <input id="name" name="name" type="text" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
        </x-form-field>
        <x-form-field name="mda_id" label="MDA (Optional)">
            <select id="mda_id" name="mda_id" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                <option value="">All MDAs (Default)</option>
                @foreach ($mdas as $mda)
                    <option value="{{ $mda->id }}">{{ $mda->name }}</option>
                @endforeach
            </select>
        </x-form-field>
        <x-form-field name="target_value" label="Target Duration" :required="true">
            <input id="target_value" name="target_value" type="number" min="1" value="5" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
        </x-form-field>
        <x-form-field name="target_unit" label="Unit" :required="true">
            <select id="target_unit" name="target_unit" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                <option value="working_days">Working Days</option>
                <option value="hours">Hours</option>
                <option value="calendar_days">Calendar Days</option>
            </select>
        </x-form-field>
        <div class="md:col-span-3 flex items-center gap-2">
            <input id="is_signed" name="is_signed" type="checkbox" value="1">
            <label for="is_signed" class="text-sm">Formally signed/approved SLA (safe to display publicly)</label>
        </div>
        <div class="text-right">
            <x-button type="submit" size="sm">Add Policy</x-button>
        </div>
    </form>

    <x-data-table caption="SLA policies">
        <x-slot:head>
            <tr>
                <th scope="col" class="px-4 py-3 text-xs">Name</th>
                <th scope="col" class="px-4 py-3 text-xs">Scope</th>
                <th scope="col" class="px-4 py-3 text-xs">Target</th>
                <th scope="col" class="px-4 py-3 text-xs">Signed Status</th>
            </tr>
        </x-slot:head>
        @foreach ($policies as $policy)
            <tr>
                <td class="px-4 py-3 text-sm font-semibold">{{ $policy->name }}</td>
                <td class="px-4 py-3 text-xs">{{ $policy->mda?->name ?? 'Global Default' }}</td>
                <td class="px-4 py-3 text-xs">{{ $policy->target_value }} {{ str_replace('_', ' ', $policy->target_unit) }}</td>
                <td class="px-4 py-3 text-xs">
                    <x-badge :tone="$policy->is_signed ? 'success' : 'warning'">{{ $policy->is_signed ? 'Signed' : 'Provisional' }}</x-badge>
                </td>
            </tr>
        @endforeach
    </x-data-table>
</div>
@endsection
