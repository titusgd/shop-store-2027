@php
    $admin = auth('admin')->user();
    $isSuperAdmin = $admin?->isSuperAdmin() ?? false;

    $navGroups = [
        [
            'label' => '營運',
            'items' => [
                ['label' => '儀表板', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard'],
                ['label' => '商品分類', 'route' => 'admin.categories.index', 'match' => 'admin.categories.*'],
                ['label' => '商品管理', 'route' => 'admin.products.index', 'match' => 'admin.products.*'],
                ['label' => '訂單對帳', 'route' => 'admin.orders.index', 'match' => 'admin.orders.*'],
            ],
        ],
    ];

    if ($isSuperAdmin) {
        $navGroups[] = [
            'label' => '系統設定',
            'items' => [
                ['label' => '語系', 'route' => 'admin.locales.index', 'match' => 'admin.locales.*'],
                ['label' => '配送區域', 'route' => 'admin.shipping-zones.index', 'match' => 'admin.shipping-zones.*'],
                ['label' => '幣別匯率', 'route' => 'admin.currencies.index', 'match' => 'admin.currencies.*'],
                ['label' => '收款帳戶', 'route' => 'admin.payment-accounts.index', 'match' => 'admin.payment-accounts.*'],
                ['label' => '系統參數', 'route' => 'admin.settings.index', 'match' => 'admin.settings.*'],
                ['label' => '管理者帳號', 'route' => 'admin.admins.index', 'match' => 'admin.admins.*'],
            ],
        ];
    }
@endphp

<aside
    data-admin-sidebar
    class="fixed inset-y-0 left-0 z-40 flex w-60 -translate-x-full flex-col bg-admin-sidebar text-white transition-transform duration-200 ease-out lg:static lg:translate-x-0"
>
    <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
        <span class="inline-flex size-9 items-center justify-center rounded-xl bg-accent text-sm font-semibold">喵</span>
        <div>
            <p class="text-sm font-semibold tracking-wide">喵爪後台</p>
            <p class="text-xs text-white/55">Admin Console</p>
        </div>
    </div>

    <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5" aria-label="後台導覽">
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
        <p>業務時區：{{ config('app.business_timezone') }}</p>
        <p class="mt-1">儲存時區：UTC</p>
    </div>
</aside>
