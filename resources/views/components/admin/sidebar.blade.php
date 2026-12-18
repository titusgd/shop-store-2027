@php
    $admin = auth('admin')->user();
    $isSuperAdmin = $admin?->isSuperAdmin() ?? false;

    $navGroups = [
        [
            'label' => __('admin.groups.operations'),
            'items' => [
                ['label' => __('admin.nav.dashboard'), 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
                ['label' => __('admin.nav.categories'), 'route' => 'admin.categories.index', 'match' => 'admin.categories.*'],
                ['label' => __('admin.nav.products'), 'route' => 'admin.products.index', 'match' => 'admin.products.*'],
                ['label' => __('admin.nav.orders'), 'route' => 'admin.orders.index', 'match' => 'admin.orders.*'],
            ],
        ],
    ];

    if ($isSuperAdmin) {
        $navGroups[] = [
            'label' => __('admin.groups.settings'),
            'items' => [
                ['label' => __('admin.nav.locales'), 'route' => 'admin.locales.index', 'match' => 'admin.locales.*'],
                ['label' => __('admin.nav.shipping_zones'), 'route' => 'admin.shipping-zones.index', 'match' => 'admin.shipping-zones.*'],
                ['label' => __('admin.nav.currencies'), 'route' => 'admin.currencies.index', 'match' => 'admin.currencies.*'],
                ['label' => __('admin.nav.payment_accounts'), 'route' => 'admin.payment-accounts.index', 'match' => 'admin.payment-accounts.*'],
                ['label' => __('admin.nav.settings'), 'route' => 'admin.settings.index', 'match' => 'admin.settings.*'],
                ['label' => __('admin.nav.admins'), 'route' => 'admin.admins.index', 'match' => 'admin.admins.*'],
            ],
        ];
    }
@endphp

<aside
    data-admin-sidebar
    class="fixed inset-y-0 left-0 z-40 flex w-60 -translate-x-full flex-col bg-admin-sidebar text-white transition-transform duration-200 ease-out lg:static lg:translate-x-0"
>
    <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
        <span class="inline-flex size-9 items-center justify-center rounded-xl bg-accent text-sm font-semibold">{{ __('admin.brand_mark') }}</span>
        <div>
            <p class="text-sm font-semibold tracking-wide">{{ __('admin.brand') }}</p>
            <p class="text-xs text-white/55">{{ __('admin.console') }}</p>
        </div>
    </div>

    <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5" aria-label="{{ __('admin.nav_aria') }}">
        @foreach ($navGroups as $group)
            <div>
                <p class="mb-2 px-3 text-[11px] font-medium uppercase tracking-[0.14em] text-white/40">
                    {{ $group['label'] }}
                </p>
                <ul class="space-y-1">
                    @foreach ($group['items'] as $item)
                        @php
                            $active = request()->routeIs($item['match']);
                        @endphp
                        <li>
                            <a
                                href="{{ route($item['route']) }}"
                                @class([
                                    'flex items-center rounded-lg px-3 py-2.5 text-sm transition',
                                    'bg-white/12 text-white' => $active,
                                    'text-white/70 hover:bg-white/8 hover:text-white' => ! $active,
                                ])
                            >
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <div class="border-t border-white/10 px-4 py-4 text-xs text-white/45">
        <p>{{ __('admin.business_timezone', ['tz' => config('app.business_timezone')]) }}</p>
        <p class="mt-1">{{ __('admin.storage_timezone') }}</p>
    </div>
</aside>
