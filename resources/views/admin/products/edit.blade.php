@extends('layouts.admin')

@section('title', '編輯商品')
@section('page_heading', '編輯商品')
@section('page_subheading', $product->translatedName())

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">編輯商品</h1>
        <p class="mt-1 text-sm text-ink-muted">庫存請用下方「調整庫存」；編輯表單不會直接覆寫現有庫存。</p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.products.update', $product) }}"
        enctype="multipart/form-data"
        class="max-w-3xl space-y-5 rounded-2xl border border-border bg-surface p-6"
    >
        @csrf
        @method('PUT')
        @include('admin.products._form', [
            'product' => $product,
            'categories' => $categories,
        ])

        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button type="submit">儲存變更</x-ui.button>
            <x-ui.button href="{{ route('admin.products.index') }}" variant="ghost">返回列表</x-ui.button>
        </div>
    </form>

    <div class="mt-8 max-w-3xl space-y-4 rounded-2xl border border-border bg-surface p-6">
        <h2 class="text-lg font-semibold text-ink">調整庫存</h2>
        <p class="text-sm text-ink-muted">手動增減須填原因，並寫入 inventory_logs（AC-10）。</p>

        <div class="space-y-4">
            @foreach ($product->skus as $sku)
                <form
                    method="POST"
                    action="{{ route('admin.products.skus.adjust-stock', [$product, $sku]) }}"
                    class="grid gap-3 rounded-xl border border-border/80 p-4 md:grid-cols-[1fr_120px_1fr_auto]"
                >
                    @csrf
                    <div>
                        <p class="text-sm font-medium text-ink">{{ $sku->sku_code }}</p>
                        <p class="text-xs text-ink-muted">{{ $sku->label() }}｜目前庫存 {{ $sku->stock_qty }}</p>
                    </div>
                    <x-ui.input name="change_qty" type="number" label="增減" :value="old('change_qty')" required />
                    <x-ui.input name="note" label="原因" :value="old('note')" required placeholder="進貨補貨／盤點修正" />
                    <div class="flex items-end">
                        <x-ui.button type="submit" size="sm" variant="secondary">調整</x-ui.button>
                    </div>
                </form>
            @endforeach
        </div>
    </div>

    <div class="mt-8 max-w-3xl overflow-hidden rounded-2xl border border-border bg-surface">
        <div class="border-b border-border px-5 py-4">
            <h2 class="text-sm font-medium text-ink">近期庫存異動</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-border bg-admin-canvas/70 text-ink-muted">
                    <tr>
                        <th class="px-5 py-3 font-medium">時間</th>
                        <th class="px-5 py-3 font-medium">SKU</th>
                        <th class="px-5 py-3 font-medium">類型</th>
                        <th class="px-5 py-3 font-medium">異動</th>
                        <th class="px-5 py-3 font-medium">原因</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($inventoryLogs as $log)
                        <tr class="border-b border-border/70 last:border-b-0">
                            <td class="px-5 py-3 whitespace-nowrap text-ink-muted">
                                {{ $log->created_at?->timezone('Asia/Taipei')->format('Y-m-d H:i') }}
                            </td>
                            <td class="px-5 py-3 font-mono text-xs">{{ $log->sku?->sku_code }}</td>
                            <td class="px-5 py-3">{{ $log->type->label() }}</td>
                            <td class="px-5 py-3 tabular-nums">
                                {{ $log->before_qty }} → {{ $log->after_qty }}
                                ({{ $log->change_qty > 0 ? '+'.$log->change_qty : $log->change_qty }})
                            </td>
                            <td class="px-5 py-3 text-ink-muted">{{ $log->note }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-ink-muted">尚無庫存異動紀錄。</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
