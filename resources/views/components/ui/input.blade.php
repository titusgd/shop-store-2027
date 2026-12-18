@props([
    'label' => null,
    'name',
    'type' => 'text',
    'help' => null,
])

@php
    $id = $attributes->get('id', $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $errorKey = str_replace('..', '.', trim($errorKey, '.'));
    $hasError = $errors->has($name) || $errors->has($errorKey);
@endphp

<div {{ $attributes->only('class')->class(['space-y-1.5']) }}>
    @if ($label)
        <label for="{{ $id }}" class="block text-sm font-medium text-ink">{{ $label }}</label>
    @endif

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        {{ $attributes->except('class')->class([
            'block w-full rounded-lg border bg-surface px-3 py-2.5 text-sm text-ink shadow-sm outline-none transition focus:ring-2 focus:ring-accent/30',
            'border-danger focus:border-danger' => $hasError,
            'border-border focus:border-accent' => ! $hasError,
        ]) }}
    >

    @if ($hasError)
        <p class="text-xs text-danger">{{ $errors->first($name) ?: $errors->first($errorKey) }}</p>
    @elseif ($help)
        <p class="text-xs text-ink-muted">{{ $help }}</p>
    @endif
</div>
