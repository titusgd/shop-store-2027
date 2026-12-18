@php
    /** @var \App\Models\Category|null $category */
    $category = $category ?? null;
    $tw = old('translations.zh-TW.name', $category?->translation('zh-TW')?->name);
    $twDesc = old('translations.zh-TW.description', $category?->translation('zh-TW')?->description);
    $cn = old('translations.zh-CN.name', $category?->translation('zh-CN')?->name);
    $cnDesc = old('translations.zh-CN.description', $category?->translation('zh-CN')?->description);
@endphp

<div class="space-y-5" data-locale-tabs>
    <div class="flex gap-2 border-b border-border pb-2">
        <button
            type="button"
            data-locale-tab="zh-TW"
            class="rounded-lg px-3 py-2 text-sm font-medium text-ink bg-surface-subtle"
        >
            繁體中文
        </button>
        <button
            type="button"
            data-locale-tab="zh-CN"
            class="rounded-lg px-3 py-2 text-sm font-medium text-ink-muted hover:bg-surface-subtle"
        >
            简体中文
        </button>
    </div>

    <div data-locale-panel="zh-TW" class="space-y-4">
        <x-ui.input
            label="名稱（必填）"
            name="translations[zh-TW][name]"
            :value="$tw"
            required
        />
        <div class="space-y-1.5">
            <label for="tw-description" class="block text-sm font-medium text-ink">說明</label>
            <textarea
                id="tw-description"
                name="translations[zh-TW][description]"
                rows="3"
                class="block w-full rounded-lg border border-border bg-surface px-3 py-2.5 text-sm text-ink shadow-sm outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/30"
            >{{ $twDesc }}</textarea>
            @error('translations.zh-TW.description')
                <p class="text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div data-locale-panel="zh-CN" class="hidden space-y-4">
        <x-ui.input
            label="名称（选填）"
            name="translations[zh-CN][name]"
            :value="$cn"
            help="未填寫時前台會 fallback 顯示繁中名稱。"
        />
        <div class="space-y-1.5">
            <label for="cn-description" class="block text-sm font-medium text-ink">说明</label>
            <textarea
                id="cn-description"
                name="translations[zh-CN][description]"
                rows="3"
                class="block w-full rounded-lg border border-border bg-surface px-3 py-2.5 text-sm text-ink shadow-sm outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/30"
            >{{ $cnDesc }}</textarea>
        </div>
    </div>
</div>

<div class="grid gap-4 md:grid-cols-2">
    <x-ui.input
        label="Slug"
        name="slug"
        :value="old('slug', $category?->slug)"
        help="可留空，系統會依繁中名稱自動產生。"
        placeholder="cat-accessories"
    />

    <x-ui.input
        label="排序"
        name="sort_order"
        type="number"
        :value="old('sort_order', $category?->sort_order ?? 0)"
        required
        help="數字愈小愈靠前。"
    />
</div>

<div class="space-y-1.5">
    <label for="parent_id" class="block text-sm font-medium text-ink">父分類</label>
    <select
        id="parent_id"
        name="parent_id"
        class="block w-full rounded-lg border border-border bg-surface px-3 py-2.5 text-sm text-ink shadow-sm outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/30"
    >
        <option value="">— 主分類（無上層）—</option>
        @foreach ($parentOptions as $id => $label)
            <option value="{{ $id }}" @selected((string) old('parent_id', $category?->parent_id) === (string) $id)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('parent_id')
        <p class="text-xs text-danger">{{ $message }}</p>
    @enderror
    <p class="text-xs text-ink-muted">僅支援兩層：子分類只能掛在主分類下。</p>
</div>

<label class="flex items-center gap-2 text-sm text-ink-muted">
    <input
        type="checkbox"
        name="is_active"
        value="1"
        class="size-4 rounded border-border text-accent focus:ring-accent/30"
        @checked(old('is_active', $category?->is_active ?? true))
    >
    啟用此分類
</label>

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
