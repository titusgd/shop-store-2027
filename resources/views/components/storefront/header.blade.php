@php
    $navItems = [
        ['label' => '新品', 'href' => '#featured'],
        ['label' => '居家', 'href' => '#categories'],
        ['label' => '餐桌', 'href' => '#categories'],
        ['label' => '香氛', 'href' => '#categories'],
        ['label' => '購物須知', 'href' => '#trust'],
    ];
@endphp

<header
    class="sticky top-0 z-50 border-b border-border/80 bg-bg/90 backdrop-blur-md"
    data-store-header
>
    <div class="store-container flex h-14 items-center justify-between xl:h-[68px]">
        <div class="flex items-center gap-3 xl:gap-8">
            <button
                type="button"
                class="inline-flex size-11 items-center justify-center rounded-md text-ink xl:hidden"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="mobile-nav"
                aria-label="開啟選單"
            >
                <svg class="size-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3 5.5h14M3 10h14M3 14.5h14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </svg>
            </button>

            <a href="{{ url('/') }}" class="font-display text-xl font-bold tracking-[0.08em] text-ink md:text-2xl">
                {{ config('app.name', '間選') }}
            </a>

            <nav class="hidden items-center gap-6 xl:flex" aria-label="主選單">
                @foreach ($navItems as $item)
                    <a href="{{ $item['href'] }}" class="text-sm text-ink-muted transition hover:text-ink">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="flex items-center gap-1 sm:gap-2">
            <button
                type="button"
                class="hidden h-11 items-center gap-2 rounded-md px-3 text-sm text-ink-muted transition hover:bg-surface-subtle hover:text-ink sm:inline-flex"
                aria-label="語系與幣別（即將開放）"
                disabled
            >
                繁中 · TWD
            </button>

            <a
                href="#featured"
                class="inline-flex size-11 items-center justify-center rounded-md text-ink transition hover:bg-surface-subtle"
                aria-label="搜尋商品"
            >
                <svg class="size-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <circle cx="9" cy="9" r="5.5" stroke="currentColor" stroke-width="1.5" />
                    <path d="M13.5 13.5 17 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </svg>
            </a>

            <a
                href="#featured"
                class="relative inline-flex size-11 items-center justify-center rounded-md text-ink transition hover:bg-surface-subtle"
                aria-label="購物車"
            >
                <svg class="size-5" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3.5 4.5h1.4l1.2 8.2h8.3l1.4-5.8H6.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="8.2" cy="15.6" r="1" fill="currentColor" />
                    <circle cx="13.8" cy="15.6" r="1" fill="currentColor" />
                </svg>
                <span class="absolute right-1.5 top-1.5 inline-flex min-w-4 items-center justify-center rounded-full bg-primary px-1 text-[10px] leading-4 text-white">0</span>
            </a>
        </div>
    </div>

    <div
        id="mobile-nav"
        class="hidden border-t border-border bg-bg xl:hidden"
        data-mobile-nav
        hidden
    >
        <nav class="store-container flex flex-col gap-1 py-3" aria-label="手機選單">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}" class="rounded-md px-3 py-3 text-sm text-ink hover:bg-surface-subtle" data-nav-link>
                    {{ $item['label'] }}
                </a>
            @endforeach
            <p class="px-3 py-2 text-xs text-ink-subtle">語系／幣別切換將於後續版本開放</p>
        </nav>
    </div>
</header>
