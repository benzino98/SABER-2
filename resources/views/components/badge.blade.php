@props([
    'tone' => 'neutral',
])

@php
    $classes = match ($tone) {
        'success' => 'bg-[var(--color-success-soft)] text-[var(--color-success)] border-[var(--color-success)]/30',
        'warning' => 'bg-[var(--color-warning-soft)] text-[var(--color-warning)] border-[var(--color-warning)]/30',
        'error' => 'bg-[var(--color-error-soft)] text-[var(--color-error)] border-[var(--color-error)]/30',
        'info' => 'bg-[var(--color-info-soft)] text-[var(--color-info)] border-[var(--color-info)]/30',
        default => 'bg-[var(--color-canvas)] text-[var(--color-ink-muted)] border-[var(--color-border)]',
    };

    $dot = match ($tone) {
        'success' => 'bg-[var(--color-success)]',
        'warning' => 'bg-[var(--color-warning)]',
        'error' => 'bg-[var(--color-error)]',
        'info' => 'bg-[var(--color-info)]',
        default => 'bg-[var(--color-ink-muted)]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-xs font-semibold border $classes"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}" aria-hidden="true"></span>
    <span>{{ $slot }}</span>
</span>
