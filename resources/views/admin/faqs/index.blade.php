@extends('layouts.admin')

@section('title', 'FAQs (CMS)')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-[var(--color-ink)]">Frequently Asked Questions</h1>

    <form method="POST" action="{{ route('admin.faqs.store') }}" class="bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-5 space-y-4">
        @csrf
        <x-form-field name="question" label="Question" :required="true">
            <input id="question" name="question" type="text" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white">
        </x-form-field>
        <x-form-field name="answer" label="Answer" :required="true">
            <textarea id="answer" name="answer" rows="3" required class="w-full rounded border border-[var(--color-border)] px-3 py-2 text-sm bg-white"></textarea>
        </x-form-field>
        <x-button type="submit" size="sm">Add FAQ</x-button>
    </form>

    <x-data-table caption="FAQs">
        <x-slot:head>
            <tr>
                <th scope="col" class="px-4 py-3 text-xs">Question</th>
                <th scope="col" class="px-4 py-3 text-xs">Status</th>
            </tr>
        </x-slot:head>
        @foreach ($faqs as $faq)
            <tr>
                <td class="px-4 py-3 text-sm font-medium">{{ $faq->question }}</td>
                <td class="px-4 py-3 text-xs"><x-badge>{{ $faq->status?->label() }}</x-badge></td>
            </tr>
        @endforeach
    </x-data-table>
</div>
@endsection
