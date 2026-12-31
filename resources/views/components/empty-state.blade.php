@props([
    'title' => 'No records found',
    'description' => 'There are no items matching your current criteria.',
])

<div {{ $attributes->merge(['class' => 'bg-[var(--color-surface)] border border-[var(--color-border)] rounded p-8 text-center']) }}>
    <h3 class="text-base font-semibold text-[var(--color-ink)]">{{ $title }}</h3>
    <p class="mt-1 text-sm text-[var(--color-ink-muted)] max-w-md mx-auto">{{ $description }}</p>
    @isset($action)
        <div class="mt-4">
            {{ $action }}
        </div>
    @endisset
</div>
