@extends('layouts.admin')

@section('title', '新增語系')
@section('page_heading', '新增語系')
@section('page_subheading', '語系管理')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">新增語系</h1>
        <p class="mt-1 text-sm text-ink-muted">新增後請同步準備 `lang/{laravel_locale}` 介面文案檔。</p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.locales.store') }}"
        class="max-w-2xl space-y-5 rounded-2xl border border-border bg-surface p-6"
    >
        @csrf

        <x-ui.input label="語系代碼" name="code" :value="old('code')" required help="例如 zh-TW、en" autofocus />
        <x-ui.input label="Laravel locale" name="laravel_locale" :value="old('laravel_locale')" required help="例如 zh_TW、en" />
        <x-ui.input label="後台顯示名稱" name="name" :value="old('name')" required />
        <x-ui.input label="原生名稱" name="native_name" :value="old('native_name')" required />
        <x-ui.input label="短標籤" name="short_label" :value="old('short_label')" required help="前台切換顯示，例如 繁中／简中" />
        <x-ui.input label="排序" name="sort_order" type="number" :value="old('sort_order', 10)" required />

        <label class="flex items-center gap-2 text-sm text-ink-muted">
            <input type="checkbox" name="is_active" value="1" class="size-4 rounded border-border text-accent" @checked(old('is_active', true))>
            啟用此語系（前台可切換）
        </label>

        <label class="flex items-center gap-2 text-sm text-ink-muted">
            <input type="checkbox" name="is_content_required" value="1" class="size-4 rounded border-border text-accent" @checked(old('is_content_required'))>
            內容翻譯必填（後台商品／分類 Tab 必填）
        </label>

        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button type="submit">建立語系</x-ui.button>
            <x-ui.button href="{{ route('admin.locales.index') }}" variant="ghost">取消</x-ui.button>
        </div>
    </form>
@endsection
