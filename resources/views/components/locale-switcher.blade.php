@props([
    'showCurrency' => false,
    'compact' => false,
])

@php
    $localeService = app(\App\Services\LocaleService::class);
    $locales = $localeService->activeLocales();
    $current = $localeService->resolveFromRequest(request());
@endphp

@if ($locales->isNotEmpty())
    <div
        {{ $attributes->class([
            'inline-flex items-center gap-1 rounded-full border border-border bg-surface px-1 py-1 text-sm',
        ]) }}
        role="navigation"
        aria-label="{{ __('store.switch_locale') }}"
    >
        @foreach ($locales as $locale)
            <a
                href="{{ route('locale.switch', ['locale' => $locale->code, 'redirect' => url()->full()]) }}"
                @class([
                    'inline-flex items-center rounded-full px-3 transition',
                    $compact ? 'h-8 text-xs' : 'h-9',
                    'bg-primary text-white' => $locale->code === $current,
                    'text-ink-muted hover:text-ink' => $locale->code !== $current,
                ])
                @if ($locale->code === $current) aria-current="true" @endif
                hreflang="{{ $locale->code }}"
            >
                {{ $locale->short_label }}
            </a>
        @endforeach
        @if ($showCurrency)
            <span class="px-2 text-ink-subtle" aria-hidden="true">· TWD</span>
        @endif
    </div>
@endif
