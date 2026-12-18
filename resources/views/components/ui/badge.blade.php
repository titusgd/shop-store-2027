@props([
    'tone' => 'neutral',
])

@php
    $classes = match ($tone) {
        'success' => 'bg-success/10 text-success',
        'warning' => 'bg-warning/10 text-warning',
        'danger' => 'bg-danger/10 text-danger',
        'accent' => 'bg-accent-soft text-accent',
        default => 'bg-surface-subtle text-ink-muted',
    };
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium', $classes]) }}>
    {{ $slot }}
</span>
