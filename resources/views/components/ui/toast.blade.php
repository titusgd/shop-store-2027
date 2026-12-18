@props([
    'message',
    'tone' => 'success',
])

@php
    $classes = match ($tone) {
        'danger' => 'border-danger/30 bg-danger/10 text-danger',
        'warning' => 'border-warning/30 bg-warning/10 text-warning',
        default => 'border-success/30 bg-success/10 text-success',
    };
@endphp

<div {{ $attributes->class(['rounded-xl border px-4 py-3 text-sm', $classes]) }} role="status">
    {{ $message }}
</div>
