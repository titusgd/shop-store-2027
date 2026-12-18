@php
    $localeService = app(\App\Services\LocaleService::class);
    $locales = $localeService->activeLocales();
    $current = $localeService->resolveFromRequest(request());
@endphp

@if ($locales->count() > 0)
    <div class="inline-flex items-center gap-1 rounded-full border border-border bg-surface px-1 py-1 text-sm">
        @foreach ($locales as $locale)
            <a
                href="{{ route('locale.switch', $locale->code) }}"
                @class([
                    'inline-flex h-9 items-center rounded-full px-3 transition',
                    'bg-primary text-white' => $locale->code === $current,
                    'text-ink-muted hover:text-ink' => $locale->code !== $current,
                ])
                @if ($locale->code === $current) aria-current="true" @endif
            >
                {{ $locale->short_label }}
            </a>
        @endforeach
        <span class="px-2 text-ink-subtle" aria-hidden="true">· TWD</span>
    </div>
@endif
