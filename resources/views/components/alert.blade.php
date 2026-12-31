@props([
    'type' => 'info',
    'title' => null,
])

@php
    $styles = match ($type) {
        'success' => 'bg-[var(--color-success-soft)] border-[var(--color-success)] text-[var(--color-ink)]',
        'warning' => 'bg-[var(--color-warning-soft)] border-[var(--color-warning)] text-[var(--color-ink)]',
        'error' => 'bg-[var(--color-error-soft)] border-[var(--color-error)] text-[var(--color-error)]',
        default => 'bg-[var(--color-info-soft)] border-[var(--color-info)] text-[var(--color-ink)]',
    };
    $role = $type === 'error' ? 'alert' : 'status';
@endphp

<div role="{{ $role }}" {{ $attributes->merge(['class' => "border-l-4 p-4 rounded-r $styles"]) }}>
    @if ($title)
        <p class="font-semibold text-sm mb-1">{{ $title }}</p>
    @endif
    <div class="text-sm leading-relaxed">
        {{ $slot }}
    </div>
</div>
