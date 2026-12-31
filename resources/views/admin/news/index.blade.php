@extends('layouts.admin')

@section('title', 'News & Notices (CMS)')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-[var(--color-ink)]">News &amp; Official Notices</h1>
        <x-button :href="route('admin.news.create')">New Notice</x-button>
    </div>

    <x-data-table caption="News and notices">
        <x-slot:head>
            <tr>
                <th scope="col" class="px-4 py-3 text-xs">Title</th>
                <th scope="col" class="px-4 py-3 text-xs">Type</th>
                <th scope="col" class="px-4 py-3 text-xs">Status</th>
                <th scope="col" class="px-4 py-3 text-xs">Published</th>
            </tr>
        </x-slot:head>
        @forelse ($posts as $post)
            <tr>
                <td class="px-4 py-3 text-sm font-semibold">{{ $post->title }}</td>
                <td class="px-4 py-3 text-xs">{{ $post->type }}</td>
                <td class="px-4 py-3 text-xs"><x-badge>{{ $post->status?->label() }}</x-badge></td>
                <td class="px-4 py-3 text-xs">{{ $post->published_at?->format('d M Y') ?? '—' }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-4 py-6 text-center text-sm text-[var(--color-ink-muted)]">No notices yet.</td></tr>
        @endforelse
    </x-data-table>
    <x-pagination :paginator="$posts" />
</div>
@endsection
