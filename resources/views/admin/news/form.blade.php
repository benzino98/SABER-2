@extends('layouts.admin')

@section('title', 'Create Notice')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-[var(--color-ink)]">Create News / Official Notice</h1>
    <form method="POST" action="{{ route('admin.news.store') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-6 space-y-4">
        @csrf
        <x-form-field name="title" label="Title" :required="true">
            <input id="title" name="title" type="text" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
        </x-form-field>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-form-field name="type" label="Notice Type" :required="true">
                <select id="type" name="type" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="notice">Official Notice</option>
                    <option value="fee_change">Fee / Procedure Change</option>
                    <option value="news">Reform News</option>
                </select>
            </x-form-field>
            <x-form-field name="mda_id" label="Responsible MDA">
                <select id="mda_id" name="mda_id" class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
                    <option value="">Secretariat</option>
                    @foreach ($mdas as $mda)
                        <option value="{{ $mda->id }}">{{ $mda->name }}</option>
                    @endforeach
                </select>
            </x-form-field>
        </div>
        <x-form-field name="summary" label="Summary" :required="true">
            <textarea id="summary" name="summary" rows="2" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white"></textarea>
        </x-form-field>
        <x-form-field name="body" label="Full Text" :required="true">
            <textarea id="body" name="body" rows="6" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white"></textarea>
        </x-form-field>
        @if (auth()->user()?->hasPermission('cms.publish'))
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="publish_now" value="1">
                <span>Approve and publish immediately</span>
            </label>
        @endif
        <div class="flex justify-end gap-3">
            <x-button variant="secondary" :href="route('admin.news.index')">Cancel</x-button>
            <x-button type="submit">Save Notice</x-button>
        </div>
    </form>
</div>
@endsection
