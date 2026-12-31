@extends('layouts.admin')

@section('title', 'MDAs & Routing')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-[var(--color-ink)]">Participating MDAs</h1>

    @can('create', App\Models\Mda::class)
        <form method="POST" action="{{ route('admin.mdas.store') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            @csrf
            <x-form-field name="name" label="MDA Official Name" :required="true">
                <input id="name" name="name" type="text" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>
            <x-form-field name="acronym" label="Acronym">
                <input id="acronym" name="acronym" type="text" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>
            <x-form-field name="email" label="Official Email">
                <input id="email" name="email" type="email" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>
            <div class="md:col-span-2 flex items-center gap-2">
                <input id="is_grm_operational" name="is_grm_operational" type="checkbox" value="1">
                <label for="is_grm_operational" class="text-sm">Mark GRM Operational (requires assigned officer &amp; escalation contact)</label>
            </div>
            <div class="text-right">
                <x-button type="submit" size="sm">Add MDA</x-button>
            </div>
        </form>
    @endcan

    <x-data-table caption="Configured MDAs">
        <x-slot:head>
            <tr>
                <th scope="col" class="px-4 py-3 text-xs">MDA</th>
                <th scope="col" class="px-4 py-3 text-xs">Acronym</th>
                <th scope="col" class="px-4 py-3 text-xs">Staff Users</th>
                <th scope="col" class="px-4 py-3 text-xs">GRM Operational</th>
            </tr>
        </x-slot:head>
        @foreach ($mdas as $mda)
            <tr>
                <td class="px-4 py-3 text-sm font-semibold">{{ $mda->name }}</td>
                <td class="px-4 py-3 text-xs">{{ $mda->acronym ?? '—' }}</td>
                <td class="px-4 py-3 text-xs">{{ $mda->users_count }}</td>
                <td class="px-4 py-3 text-xs">
                    <x-badge :tone="$mda->is_grm_operational ? 'success' : 'warning'">
                        {{ $mda->is_grm_operational ? 'Operational' : 'Pending Setup' }}
                    </x-badge>
                </td>
            </tr>
        @endforeach
    </x-data-table>
    <x-pagination :paginator="$mdas" />
</div>
@endsection
