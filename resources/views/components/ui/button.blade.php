@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
])

@php
    $classes = match ($variant) {
        'secondary' => 'border border-border bg-surface text-ink hover:bg-surface-subtle',
        'ghost' => 'border border-border bg-transparent text-ink hover:bg-surface',
        'danger' => 'bg-danger text-white hover:brightness-95',
        default => 'bg-primary text-white hover:bg-primary-hover',
    };

    $sizes = match ($size) {
        'sm' => 'h-9 px-3 text-xs',
        'lg' => 'h-12 px-6 text-base',
        default => 'h-11 px-5 text-sm',
    };
@endphp

@if ($href)
    <a
        href="{{ $href }}"
        {{ $attributes->class([
            'inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-lg font-medium transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent',
            $classes,
            $sizes,
        ]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->class([
            'inline-flex shrink-0 items-center justify-center whitespace-nowrap rounded-lg font-medium transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent',
            $classes,
            $sizes,
        ]) }}
    >
        {{ $slot }}
    </button>
@endif
