@extends('layouts.admin')

@section('title', 'Users & Roles')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-[var(--color-ink)]">Users &amp; Roles</h1>

    <form method="POST" action="{{ route('admin.users.store') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        @csrf
        <x-form-field name="name" label="Full Name" :required="true">
            <input id="name" name="name" type="text" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
        </x-form-field>
        <x-form-field name="email" label="Official Email" :required="true">
            <input id="email" name="email" type="email" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
        </x-form-field>
        <x-form-field name="password" label="Initial Password" :required="true">
            <input id="password" name="password" type="password" required minlength="10" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
        </x-form-field>
        <x-form-field name="role_id" label="Role" :required="true">
            <select id="role_id" name="role_id" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->label }}</option>
                @endforeach
            </select>
        </x-form-field>
        <x-form-field name="mda_id" label="Assigned MDA (for MDA roles)">
            <select id="mda_id" name="mda_id" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                <option value="">Central / Cross-cutting</option>
                @foreach ($mdas as $mda)
                    <option value="{{ $mda->id }}">{{ $mda->name }}</option>
                @endforeach
            </select>
        </x-form-field>
        <div class="text-right">
            <x-button type="submit" size="sm">Create Staff User</x-button>
        </div>
    </form>

    <x-data-table caption="Staff users">
        <x-slot:head>
            <tr>
                <th scope="col" class="px-4 py-3 text-xs">Name</th>
                <th scope="col" class="px-4 py-3 text-xs">Email</th>
                <th scope="col" class="px-4 py-3 text-xs">Role</th>
                <th scope="col" class="px-4 py-3 text-xs">MDA</th>
                <th scope="col" class="px-4 py-3 text-xs">Status</th>
                <th scope="col" class="px-4 py-3 text-xs text-right">Action</th>
            </tr>
        </x-slot:head>
        @foreach ($users as $u)
            <tr>
                <td class="px-4 py-3 text-sm font-semibold">{{ $u->name }}</td>
                <td class="px-4 py-3 text-xs">{{ $u->email }}</td>
                <td class="px-4 py-3 text-xs">{{ $u->roles->pluck('label')->implode(', ') }}</td>
                <td class="px-4 py-3 text-xs">{{ $u->mda?->acronym ?? 'Central' }}</td>
                <td class="px-4 py-3 text-xs">
                    <x-badge :tone="$u->is_active ? 'success' : 'error'">{{ $u->is_active ? 'Active' : 'Disabled' }}</x-badge>
                </td>
                <td class="px-4 py-3 text-right">
                    <form method="POST" action="{{ route('admin.users.toggle-active', $u) }}">
                        @csrf
                        <x-button type="submit" variant="secondary" size="sm">{{ $u->is_active ? 'Disable' : 'Activate' }}</x-button>
                    </form>
                </td>
            </tr>
        @endforeach
    </x-data-table>
    <x-pagination :paginator="$users" />
</div>
@endsection
