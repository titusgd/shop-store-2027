@php
    /** @var \App\Models\Product|null $product */
    $product = $product ?? null;
    $hasVariants = (bool) old('has_variants', $product?->options?->isNotEmpty() ?? false);
    $defaultSku = $product?->skus?->first();
    $tw = old('translations.zh-TW.name', $product?->translation('zh-TW')?->name);
    $twShort = old('translations.zh-TW.short_description', $product?->translation('zh-TW')?->short_description);
    $twDesc = old('translations.zh-TW.description', $product?->translation('zh-TW')?->description);
    $cn = old('translations.zh-CN.name', $product?->translation('zh-CN')?->name);
    $cnShort = old('translations.zh-CN.short_description', $product?->translation('zh-CN')?->short_description);
    $cnDesc = old('translations.zh-CN.description', $product?->translation('zh-CN')?->description);
@endphp

<div class="space-y-5" data-locale-tabs>
    <div class="flex gap-2 border-b border-border pb-2">
        <button type="button" data-locale-tab="zh-TW" class="rounded-lg bg-surface-subtle px-3 py-2 text-sm font-medium text-ink">繁體中文</button>
        <button type="button" data-locale-tab="zh-CN" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-muted hover:bg-surface-subtle">简体中文</button>
    </div>

    <div data-locale-panel="zh-TW" class="space-y-4">
        <x-ui.input label="名稱（必填）" name="translations[zh-TW][name]" :value="$tw" required />
        <x-ui.input label="簡述" name="translations[zh-TW][short_description]" :value="$twShort" />
        <div class="space-y-1.5">
            <label for="tw-description" class="block text-sm font-medium text-ink">詳細說明</label>
            <textarea id="tw-description" name="translations[zh-TW][description]" rows="5" class="block w-full rounded-lg border border-border bg-surface px-3 py-2.5 text-sm text-ink shadow-sm outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/30">{{ $twDesc }}</textarea>
        </div>
    </div>

    <div data-locale-panel="zh-CN" class="hidden space-y-4">
        <x-ui.input label="名称（选填）" name="translations[zh-CN][name]" :value="$cn" help="未填時前台 fallback 繁中。" />
        <x-ui.input label="简述" name="translations[zh-CN][short_description]" :value="$cnShort" />
        <div class="space-y-1.5">
            <label for="cn-description" class="block text-sm font-medium text-ink">详细说明</label>
            <textarea id="cn-description" name="translations[zh-CN][description]" rows="5" class="block w-full rounded-lg border border-border bg-surface px-3 py-2.5 text-sm text-ink shadow-sm outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/30">{{ $cnDesc }}</textarea>
        </div>
    </div>
</div>

<div class="grid gap-4 md:grid-cols-2">
    <div class="space-y-1.5">
        <label for="category_id" class="block text-sm font-medium text-ink">分類</label>
        <select id="category_id" name="category_id" required class="block w-full rounded-lg border border-border bg-surface px-3 py-2.5 text-sm text-ink shadow-sm outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/30">
            <option value="">— 請選擇 —</option>
            @foreach ($categories as $id => $label)
                <option value="{{ $id }}" @selected((string) old('category_id', $product?->category_id) === (string) $id)>{{ $label }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="text-xs text-danger">{{ $message }}</p> @enderror
    </div>

    <div class="space-y-1.5">
        <label for="status" class="block text-sm font-medium text-ink">上下架狀態</label>
        <select id="status" name="status" required class="block w-full rounded-lg border border-border bg-surface px-3 py-2.5 text-sm text-ink shadow-sm outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/30">
            @foreach (\App\Enums\ProductStatus::cases() as $case)
                <option value="{{ $case->value }}" @selected(old('status', $product?->status?->value ?? 'draft') === $case->value)>{{ $case->label() }}</option>
            @endforeach
        </select>
    </div>

    <x-ui.input label="Slug" name="slug" :value="old('slug', $product?->slug)" help="可留空，依繁中名稱自動產生。" />
    <x-ui.input label="排序" name="sort_order" type="number" :value="old('sort_order', $product?->sort_order ?? 0)" required />
</div>

<div class="space-y-3">
    <div class="space-y-1.5">
        <label for="product-images" class="block text-sm font-medium text-ink">商品圖片</label>
        <input id="product-images" type="file" name="images[]" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp" multiple class="block w-full text-sm text-ink file:mr-3 file:rounded-lg file:border-0 file:bg-surface-subtle file:px-3 file:py-2 file:text-sm file:font-medium file:text-ink">
        <p class="text-xs text-ink-muted">JPG／PNG／WebP，單檔 ≤ 5MB，可多選。第一張預設為主圖。</p>
        @error('images') <p class="text-xs text-danger">{{ $message }}</p> @enderror
        @error('images.*') <p class="text-xs text-danger">{{ $message }}</p> @enderror
    </div>

    @if ($product?->images?->isNotEmpty())
        <div class="grid gap-3 sm:grid-cols-2">
            @foreach ($product->images as $image)
                <label class="flex items-start gap-3 rounded-xl border border-border p-3">
                    <img src="{{ $image->url() }}" alt="" class="size-16 rounded-lg object-cover">
                    <div class="space-y-2 text-sm">
                        <label class="flex items-center gap-2 text-ink-muted">
                            <input type="radio" name="primary_image_id" value="{{ $image->id }}" @checked(old('primary_image_id', $product->primaryImage()?->id) == $image->id)>
                            設為主圖
                        </label>
                        <label class="flex items-center gap-2 text-danger">
                            <input type="checkbox" name="remove_image_ids[]" value="{{ $image->id }}">
                            刪除
                        </label>
                    </div>
                </label>
            @endforeach
        </div>
    @endif
</div>

<label class="flex items-center gap-2 text-sm text-ink-muted">
    <input
        type="checkbox"
        name="has_variants"
        value="1"
        class="size-4 rounded border-border text-accent focus:ring-accent/30"
        data-variants-toggle
        @checked($hasVariants)
    >
    啟用多規格（顏色 × 尺寸等）
</label>

<div data-single-sku class="{{ $hasVariants ? 'hidden' : '' }} space-y-4 rounded-xl border border-border/80 p-4">
    <h3 class="text-sm font-semibold text-ink">預設 SKU（單規格）</h3>
    @if ($defaultSku)
        <input type="hidden" name="sku[id]" value="{{ old('sku.id', $defaultSku->id) }}">
    @endif
    <div class="grid gap-4 md:grid-cols-2">
        <x-ui.input label="SKU 代碼" name="sku[sku_code]" :value="old('sku.sku_code', $defaultSku?->sku_code)" required />
        <x-ui.input label="售價（TWD）" name="sku[price_twd]" type="number" :value="old('sku.price_twd', $defaultSku?->price_twd ?? 0)" required />
        @unless ($product)
            <x-ui.input label="初始庫存" name="sku[stock_qty]" type="number" :value="old('sku.stock_qty', 0)" required />
        @else
            <div class="space-y-1.5">
                <p class="block text-sm font-medium text-ink">目前庫存</p>
                <p class="rounded-lg border border-border bg-admin-canvas/40 px-3 py-2.5 text-sm tabular-nums text-ink">{{ $defaultSku?->stock_qty ?? 0 }}（請用頁面下方調整）</p>
            </div>
        @endunless
        <x-ui.input label="重量（克，選填）" name="sku[weight_grams]" type="number" :value="old('sku.weight_grams', $defaultSku?->weight_grams)" />
    </div>
    <label class="flex items-center gap-2 text-sm text-ink-muted">
        <input type="checkbox" name="sku[is_active]" value="1" class="size-4 rounded border-border text-accent" @checked(old('sku.is_active', $defaultSku?->is_active ?? true))>
        啟用此 SKU
    </label>
</div>

<div data-variant-sku class="{{ $hasVariants ? '' : 'hidden' }} space-y-4 rounded-xl border border-border/80 p-4">
    <h3 class="text-sm font-semibold text-ink">多規格定義（最多 2 組屬性）</h3>
    <p class="text-xs text-ink-muted">範例：顏色（米白／黑色）＋ 尺寸（S／M）。下方 SKU 以 value_indexes 對應選項值。</p>

    @php
        $options = old('options');
        if ($options === null && $product) {
            $options = $product->options->map(function ($option) {
                return [
                    'name' => [
                        'zh-TW' => $option->translatedName('zh-TW'),
                        'zh-CN' => $option->translatedName('zh-CN'),
                    ],
                    'values' => $option->values->map(fn ($value) => [
                        'zh-TW' => $value->translatedValue('zh-TW'),
                        'zh-CN' => $value->translatedValue('zh-CN'),
                    ])->all(),
                ];
            })->all();
        }
        $options = $options ?: [
            [
                'name' => ['zh-TW' => '顏色', 'zh-CN' => '颜色'],
                'values' => [
                    ['zh-TW' => '米白', 'zh-CN' => '米白'],
                    ['zh-TW' => '黑色', 'zh-CN' => '黑色'],
                ],
            ],
        ];
    @endphp

    @foreach ($options as $oi => $option)
        <div class="space-y-3 rounded-lg border border-border/60 p-3">
            <div class="grid gap-3 md:grid-cols-2">
                <x-ui.input :label="'規格'.($oi + 1).'名稱（繁）'" :name="'options['.$oi.'][name][zh-TW]'" :value="$option['name']['zh-TW'] ?? ''" />
                <x-ui.input :label="'规格'.($oi + 1).'名称（简）'" :name="'options['.$oi.'][name][zh-CN]'" :value="$option['name']['zh-CN'] ?? ''" />
            </div>
            @foreach (($option['values'] ?? []) as $vi => $value)
                <div class="grid gap-3 md:grid-cols-2">
                    <x-ui.input :label="'值'.($vi + 1).'（繁）'" :name="'options['.$oi.'][values]['.$vi.'][zh-TW]'" :value="$value['zh-TW'] ?? ''" />
                    <x-ui.input :label="'值'.($vi + 1).'（简）'" :name="'options['.$oi.'][values]['.$vi.'][zh-CN]'" :value="$value['zh-CN'] ?? ''" />
                </div>
            @endforeach
        </div>
    @endforeach

    <h3 class="pt-2 text-sm font-semibold text-ink">SKU 列</h3>
    @php
        $skuRows = old('skus');
        if ($skuRows === null && $product && $hasVariants) {
            $skuRows = $product->skus->map(function ($sku) use ($product) {
                $indexes = [];
                foreach ($product->options as $oi => $option) {
                    foreach ($option->values as $vi => $value) {
                        if ($sku->optionValues->contains('id', $value->id)) {
                            $indexes[$oi] = $vi;
                        }
                    }
                }

                return [
                    'id' => $sku->id,
                    'sku_code' => $sku->sku_code,
                    'price_twd' => $sku->price_twd,
                    'is_active' => $sku->is_active,
                    'weight_grams' => $sku->weight_grams,
                    'value_indexes' => $indexes,
                ];
            })->all();
        }
        $skuRows = $skuRows ?: [
            ['sku_code' => '', 'price_twd' => 0, 'stock_qty' => 0, 'value_indexes' => [0 => 0]],
            ['sku_code' => '', 'price_twd' => 0, 'stock_qty' => 0, 'value_indexes' => [0 => 1]],
        ];
    @endphp

    @foreach ($skuRows as $si => $row)
        <div class="grid gap-3 rounded-lg border border-border/60 p-3 md:grid-cols-2">
            @if (! empty($row['id']))
                <input type="hidden" name="skus[{{ $si }}][id]" value="{{ $row['id'] }}">
            @endif
            <x-ui.input label="SKU 代碼" :name="'skus['.$si.'][sku_code]'" :value="$row['sku_code'] ?? ''" />
            <x-ui.input label="售價（TWD）" :name="'skus['.$si.'][price_twd]'" type="number" :value="$row['price_twd'] ?? 0" />
            @unless ($product)
                <x-ui.input label="初始庫存" :name="'skus['.$si.'][stock_qty]'" type="number" :value="$row['stock_qty'] ?? 0" />
            @endunless
            <x-ui.input label="規格值索引（選項0的值序）" :name="'skus['.$si.'][value_indexes][0]'" type="number" :value="$row['value_indexes'][0] ?? 0" help="0=第一個值，1=第二個值…" />
            <label class="flex items-center gap-2 self-end text-sm text-ink-muted md:col-span-2">
                <input type="checkbox" name="skus[{{ $si }}][is_active]" value="1" class="size-4 rounded border-border text-accent" @checked($row['is_active'] ?? true)>
                啟用此 SKU
            </label>
        </div>
    @endforeach
</div>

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
            tabs.forEach((tab) => tab.addEventListener('click', () => activate(tab.getAttribute('data-locale-tab'))));
        });

        const toggle = document.querySelector('[data-variants-toggle]');
        const single = document.querySelector('[data-single-sku]');
        const variant = document.querySelector('[data-variant-sku]');
        const setDisabled = (root, disabled) => {
            root?.querySelectorAll('input, select, textarea').forEach((el) => {
                el.disabled = disabled;
            });
        };
        const syncVariantUi = () => {
            const on = !!toggle?.checked;
            single?.classList.toggle('hidden', on);
            variant?.classList.toggle('hidden', !on);
            setDisabled(single, on);
            setDisabled(variant, !on);
        };
        toggle?.addEventListener('change', syncVariantUi);
        syncVariantUi();
    </script>
@endpush
