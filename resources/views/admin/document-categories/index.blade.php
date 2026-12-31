@extends('layouts.admin')

@section('title', 'Document Categories')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-[var(--color-ink)]">Document Categories</h1>

    <form method="POST" action="{{ route('admin.document-categories.store') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        @csrf
        <div class="md:col-span-4">
            <x-form-field name="name" label="Category Name" :required="true">
                <input id="name" name="name" type="text" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>
        </div>
        <div class="md:col-span-4">
            <x-form-field name="description" label="Description">
                <input id="description" name="description" type="text" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>
        </div>
        <div class="md:col-span-2">
            <x-form-field name="sort_order" label="Order">
                <input id="sort_order" name="sort_order" type="number" min="0" value="10" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
            </x-form-field>
        </div>
        <div class="md:col-span-2">
            <x-button type="submit" size="sm" class="w-full">Add Category</x-button>
        </div>
    </form>

    <x-data-table caption="Document categories">
        <x-slot:head>
            <tr>
                <th scope="col" class="px-4 py-3 text-xs">Order</th>
                <th scope="col" class="px-4 py-3 text-xs">Name &amp; Description</th>
                <th scope="col" class="px-4 py-3 text-xs">Documents</th>
                <th scope="col" class="px-4 py-3 text-xs">Status</th>
                <th scope="col" class="px-4 py-3 text-xs text-right">Actions</th>
            </tr>
        </x-slot:head>
        @foreach ($categories as $cat)
            <tr>
                <td class="px-4 py-3 text-xs">{{ $cat->sort_order }}</td>
                <td class="px-4 py-3">
                    <form method="POST" action="{{ route('admin.document-categories.update', $cat) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PUT')
                        <input name="name" type="text" value="{{ $cat->name }}" required class="rounded border border-[var(--color-border)] px-2 py-1 text-xs bg-white font-semibold">
                        <input name="description" type="text" value="{{ $cat->description }}" placeholder="Description" class="rounded border border-[var(--color-border)] px-2 py-1 text-xs bg-white w-56">
                        <input name="sort_order" type="number" value="{{ $cat->sort_order }}" class="rounded border border-[var(--color-border)] px-2 py-1 text-xs bg-white w-16">
                        <label class="flex items-center gap-1 text-xs">
                            <input type="checkbox" name="is_active" value="1" @checked($cat->is_active)>
                            <span>Active</span>
                        </label>
                        <x-button type="submit" variant="secondary" size="sm">Save</x-button>
                    </form>
                </td>
                <td class="px-4 py-3 text-xs">{{ $cat->documents_count }}</td>
                <td class="px-4 py-3 text-xs">
                    <x-badge :tone="$cat->is_active ? 'success' : 'neutral'">{{ $cat->is_active ? 'Active' : 'Inactive' }}</x-badge>
                </td>
                <td class="px-4 py-3 text-right">
                    <form method="POST" action="{{ route('admin.document-categories.destroy', $cat) }}" onsubmit="return confirm('Delete this category?');">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="danger" size="sm">Delete</x-button>
                    </form>
                </td>
            </tr>
        @endforeach
    </x-data-table>
</div>
@endsection
