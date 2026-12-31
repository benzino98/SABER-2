@props([
    'caption' => null,
])

<div {{ $attributes->merge(['class' => 'bg-[var(--color-surface)] border border-[var(--color-border)] rounded overflow-hidden']) }}>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-[var(--color-border)] text-left text-sm">
            @if ($caption)
                <caption class="sr-only">{{ $caption }}</caption>
            @endif
            @isset($head)
                <thead class="bg-[var(--color-canvas)] text-[var(--color-ink)] font-semibold">
                    {{ $head }}
                </thead>
            @endisset
            <tbody class="divide-y divide-[var(--color-border)] bg-[var(--color-surface)]">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
