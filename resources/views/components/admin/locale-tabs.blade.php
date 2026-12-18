@props([
    'name' => 'locale-tabs',
])

@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\Locale> $locales */
    $locales = app(\App\Services\LocaleService::class)->contentLocales();
@endphp

<div {{ $attributes->class(['space-y-4']) }} data-locale-tabs data-locale-tabs-name="{{ $name }}">
    <div class="flex flex-wrap gap-2 border-b border-border pb-2" role="tablist" aria-label="{{ __('admin.locales.content_tabs_aria') }}">
        @foreach ($locales as $locale)
            <button
                type="button"
                role="tab"
                data-locale-tab="{{ $locale->code }}"
                class="rounded-lg px-3 py-2 text-sm font-medium {{ $loop->first ? 'bg-surface-subtle text-ink' : 'text-ink-muted hover:bg-surface-subtle' }}"
            >
                {{ $locale->name }}
                @if ($locale->is_content_required)
                    <span class="text-danger">*</span>
                @endif
            </button>
        @endforeach
    </div>

    {{ $slot }}
</div>

@once
    @push('scripts')
        <script>
            document.querySelectorAll('[data-locale-tabs]').forEach((root) => {
                const tabs = root.querySelectorAll('[data-locale-tab]');
                const panels = root.querySelectorAll('[data-locale-panel]');

                const activate = (locale) => {
                    tabs.forEach((tab) => {
                        const active = tab.getAttribute('data-locale-tab') === locale;
                        tab.classList.toggle('bg-surface-subtle', active);
                        tab.classList.toggle('text-ink', active);
                        tab.classList.toggle('text-ink-muted', !active);
                    });

                    panels.forEach((panel) => {
                        panel.classList.toggle('hidden', panel.getAttribute('data-locale-panel') !== locale);
                    });
                };

                tabs.forEach((tab) => {
                    tab.addEventListener('click', () => activate(tab.getAttribute('data-locale-tab')));
                });
            });
        </script>
    @endpush
@endonce
