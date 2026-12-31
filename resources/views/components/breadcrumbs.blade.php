@props([
    'items' => [],
])

@if (count($items) > 0)
    <nav aria-label="Breadcrumb" class="mb-6 text-sm text-[var(--color-ink-muted)]">
        <ol class="flex flex-wrap items-center gap-2">
            @foreach ($items as $item)
                <li class="flex items-center gap-2">
                    @if (! $loop->first)
                        <span aria-hidden="true" class="text-[var(--color-border)]">/</span>
                    @endif
                    @if (! empty($item['url']) && ! $loop->last)
                        <a href="{{ $item['url'] }}" class="underline decoration-[var(--color-border)] hover:text-[var(--color-primary)]">
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span class="font-medium text-[var(--color-ink)]" aria-current="page">{{ $item['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
