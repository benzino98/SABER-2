@props([
    'events' => collect(),
])

@if ($events->isEmpty())
    <p class="text-sm text-[var(--color-ink-muted)]">No timeline events recorded yet.</p>
@else
    <ol class="relative border-l-2 border-[var(--color-border)] ml-2 space-y-5">
        @foreach ($events as $event)
            <li class="pl-5 relative">
                <span class="absolute -left-[7px] top-1.5 h-3 w-3 rounded-full bg-[var(--color-primary)] border-2 border-white" aria-hidden="true"></span>
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <p class="text-sm font-semibold text-[var(--color-ink)]">{{ $event['title'] }}</p>
                    <time class="text-xs text-[var(--color-ink-muted)]">{{ $event['timestamp'] }}</time>
                </div>
                @if (! empty($event['description']))
                    <p class="text-sm text-[var(--color-ink-muted)] mt-0.5">{{ $event['description'] }}</p>
                @endif
            </li>
        @endforeach
    </ol>
@endif
