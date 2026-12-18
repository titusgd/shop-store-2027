@props([
    'message',
    'tone' => 'success',
    'floating' => false,
    'dismissible' => false,
    'duration' => null,
])

@php
    // Use fully opaque surfaces so floating toasts never show content underneath.
    $classes = match ($tone) {
        'danger' => 'border-danger bg-white text-danger',
        'warning' => 'border-warning bg-white text-warning',
        default => 'border-success bg-white text-success',
    };

    $shellClasses = $floating
        ? 'pointer-events-auto w-full max-w-sm rounded-xl border-2 px-4 py-3 text-sm shadow-[0_16px_40px_rgba(31,31,29,0.18)] transition duration-200 ease-out'
        : 'rounded-xl border-2 px-4 py-3 text-sm';

    $toastAttributes = [
        'role' => 'status',
    ];

    if ($floating || $dismissible) {
        $toastAttributes['data-flash-toast'] = true;
    }

    if ($duration !== null) {
        $toastAttributes['data-duration'] = (string) $duration;
    }
@endphp

<div {{ $attributes->merge($toastAttributes)->class([$shellClasses, $classes]) }}>
    <div class="flex items-start gap-3">
        <p class="min-w-0 flex-1 font-medium leading-6">{{ $message }}</p>

        @if ($dismissible)
            <button
                type="button"
                data-flash-toast-close
                class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg text-current transition hover:bg-black/8 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                aria-label="關閉提示"
            >
                <svg viewBox="0 0 20 20" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" d="M5 5l10 10M15 5L5 15" />
                </svg>
            </button>
        @endif
    </div>
</div>
