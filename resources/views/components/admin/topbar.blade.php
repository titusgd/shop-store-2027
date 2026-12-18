@php
    $admin = auth('admin')->user();
@endphp

<header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-border bg-admin-canvas/95 px-4 backdrop-blur md:px-6">
    <div class="flex items-center gap-3">
        <button
            type="button"
            data-admin-nav-toggle
            class="inline-flex size-10 items-center justify-center rounded-lg border border-border bg-surface text-ink lg:hidden"
            aria-expanded="false"
            aria-controls="admin-sidebar"
            aria-label="開啟選單"
        >
            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
        </button>

        <div>
            <p class="text-sm font-medium text-ink">@yield('page_heading', '儀表板')</p>
            <p class="text-xs text-ink-muted">@yield('page_subheading', '喵爪營運後台')</p>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <div class="hidden text-right sm:block">
            <p class="text-sm font-medium text-ink">{{ $admin?->name }}</p>
            <p class="text-xs text-ink-muted">{{ $admin?->role->label() }}</p>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <x-ui.button type="submit" variant="ghost" size="sm">登出</x-ui.button>
        </form>
    </div>
</header>
