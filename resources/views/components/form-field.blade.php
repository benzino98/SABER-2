@props([
    'name',
    'label',
    'required' => false,
    'hint' => null,
    'id' => null,
])

@php
    $fieldId = $id ?? $name;
    $hasError = $errors->has($name);
    $describedBy = collect([
        $hint ? "{$fieldId}-hint" : null,
        $hasError ? "{$fieldId}-error" : null,
    ])->filter()->implode(' ');
@endphp

<div {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    <label for="{{ $fieldId }}" class="block text-sm font-semibold text-[var(--color-ink)]">
        {{ $label }}
        @if ($required)
            <span class="text-[var(--color-error)]" aria-hidden="true">*</span>
            <span class="sr-only">(required)</span>
        @endif
    </label>

    @if ($hint)
        <p id="{{ $fieldId }}-hint" class="text-xs text-[var(--color-ink-muted)]">
            {{ $hint }}
        </p>
    @endif

    <div>
        {{ $slot }}
    </div>

    @error($name)
        <p id="{{ $fieldId }}-error" role="alert" class="text-xs font-medium text-[var(--color-error)]">
            {{ $message }}
        </p>
    @enderror
</div>
