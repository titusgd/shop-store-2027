@props([
    'label',
    'value',
    'hint' => null,
    'tone' => 'neutral',
])

@php
    $accent = match ($tone) {
        'success' => 'border-l-success',
        'warning' => 'border-l-warning',
        'danger' => 'border-l-danger',
        'accent' => 'border-l-accent',
        default => 'border-l-border',
    };
@endphp

<article {{ $attributes->class(['rounded-2xl border border-border bg-surface p-5 shadow-[0_8px_24px_rgba(31,31,29,0.04)] border-l-4', $accent]) }}>
    <p class="text-sm text-ink-muted">{{ $label }}</p>
    <p class="mt-2 text-3xl font-semibold tabular-nums tracking-tight text-ink">{{ $value }}</p>
    @if ($hint)
        <p class="mt-2 text-xs text-ink-subtle">{{ $hint }}</p>
    @endif
</article>
