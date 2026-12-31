@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
    'size' => 'md',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold rounded border transition-colors focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)] disabled:opacity-60 disabled:cursor-not-allowed';

    $sizes = match ($size) {
        'sm' => 'px-3 py-1.5 text-sm',
        'lg' => 'px-5 py-3 text-base',
        default => 'px-4 py-2 text-sm',
    };

    $variants = match ($variant) {
        'secondary' => 'bg-[var(--color-surface)] text-[var(--color-ink)] border-[var(--color-border)] hover:bg-[var(--color-canvas)]',
        'danger' => 'bg-[var(--color-error)] text-white border-[var(--color-error)] hover:opacity-90',
        'ghost' => 'bg-transparent text-[var(--color-primary)] border-transparent hover:bg-[var(--color-primary-soft)]',
        default => 'bg-[var(--color-primary)] text-white border-[var(--color-primary)] hover:bg-[var(--color-primary-hover)]',
    };

    $classes = "$base $sizes $variants";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
