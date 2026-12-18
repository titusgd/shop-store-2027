@extends('layouts.admin')

@section('title', __('admin.products.title'))
@section('page_heading', __('admin.products.heading'))
@section('page_subheading', __('admin.products.subheading'))

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('admin.products.manage') }}</h1>
            <p class="mt-1 text-sm text-ink-muted">{{ __('admin.products.hint') }}</p>
        </div>
        <x-ui.button href="{{ route('admin.products.create') }}">{{ __('admin.products.add') }}</x-ui.button>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="mb-4 flex flex-wrap gap-3">
        <div class="min-w-[220px] flex-1">
            <x-ui.input
                name="q"
                :label="__('admin.products.search')"
                :value="$search"
                :placeholder="__('admin.products.search_placeholder')"
            />
        </div>
        <div class="min-w-[160px]">
            <label for="status" class="mb-1.5 block text-sm font-medium text-ink">{{ __('admin.products.status_filter') }}</label>
            <select
                id="status"
                name="status"
                class="block w-full rounded-lg border border-border bg-surface px-3 py-2.5 text-sm text-ink shadow-sm outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/30"
            >
                <option value="">{{ __('admin.products.all_status') }}</option>
                @foreach ($statuses as $case)
                    <option value="{{ $case->value }}" @selected($status === $case->value)>{{ $case->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-2">
            <x-ui.button type="submit" variant="secondary">{{ __('admin.products.search') }}</x-ui.button>
            @if ($search !== '' || $status !== '')
                <x-ui.button href="{{ route('admin.products.index') }}" variant="ghost">{{ __('admin.products.clear') }}</x-ui.button>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-border bg-surface">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-border bg-admin-canvas/70 text-ink-muted">
                    <tr>
                        <th class="px-5 py-3 font-medium">圖片</th>
                        <th class="px-5 py-3 font-medium">商品</th>
                        <th class="px-5 py-3 font-medium">分類</th>
                        <th class="px-5 py-3 font-medium">起價</th>
                        <th class="px-5 py-3 font-medium">SKU／庫存</th>
                        <th class="px-5 py-3 font-medium">狀態</th>
                        <th class="px-5 py-3 font-medium text-right whitespace-nowrap">操作</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        @php
                            $primary = $product->primaryImage();
                            $toggleLabel = $product->status === \App\Enums\ProductStatus::Active ? '下架' : '上架';
                        @endphp
                        <tr class="border-b border-border/70 last:border-b-0">
                            <td class="px-5 py-4">
                                @if ($primary)
                                    <img src="{{ $primary->url() }}" alt="" class="size-12 rounded-lg object-cover ring-1 ring-border">
                                @else
                                    <span class="inline-flex size-12 items-center justify-center rounded-lg bg-admin-canvas text-xs text-ink-subtle ring-1 ring-border">無</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-ink">{{ $product->translatedName() }}</p>
                                <p class="mt-0.5 font-mono text-xs text-ink-subtle">{{ $product->slug }}</p>
                            </td>
                            <td class="px-5 py-4 text-ink-muted">{{ $product->category?->translatedName() ?? '—' }}</td>
                            <td class="px-5 py-4 tabular-nums text-ink">NT$ {{ number_format((float) $product->base_price_twd, 0) }}</td>
                            <td class="px-5 py-4 text-ink-muted">
                                <span class="tabular-nums">{{ $product->skus_count }} SKU</span>
                                <span class="text-ink-subtle">／庫存 {{ $product->totalStock() }}</span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <x-ui.badge :tone="match ($product->status) {
                                    \App\Enums\ProductStatus::Active => 'success',
                                    \App\Enums\ProductStatus::Draft => 'warning',
                                    default => 'danger',
                                }">
                                    {{ $product->status->label() }}
                                </x-ui.badge>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex flex-nowrap items-center justify-end gap-2">
                                    <x-ui.button href="{{ route('admin.products.edit', $product) }}" variant="ghost" size="sm">編輯</x-ui.button>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.products.toggle-status', $product) }}"
                                        class="shrink-0"
                                        onsubmit="return confirm(@js('確定要'.$toggleLabel.'此商品？'))"
                                    >
                                        @csrf
                                        <x-ui.button type="submit" size="sm" variant="secondary">{{ $toggleLabel }}</x-ui.button>
                                    </form>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.products.destroy', $product) }}"
                                        class="shrink-0"
                                        onsubmit="return confirm(@js('確定刪除商品「'.$product->translatedName().'」？'))"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.button type="submit" size="sm" variant="danger">刪除</x-ui.button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center text-ink-muted">
                                <p class="font-medium text-ink">{{ __('admin.products.empty') }}</p>
                                <p class="mt-2 text-sm">{{ __('admin.products.empty_hint') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="border-t border-border px-5 py-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
