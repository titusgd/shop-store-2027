@extends('layouts.admin')

@section('title', '編輯語系')
@section('page_heading', '編輯語系')
@section('page_subheading', $locale->code)

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">編輯語系</h1>
        <p class="mt-1 text-sm text-ink-muted">
            代碼固定為 <span class="font-mono">{{ $locale->code }}</span>
            （Laravel <span class="font-mono">{{ $locale->laravel_locale }}</span>）
            @if ($locale->is_default)
                · 此為預設語系，不可停用
            @endif
        </p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.locales.update', $locale) }}"
        class="max-w-2xl space-y-5 rounded-2xl border border-border bg-surface p-6"
    >
        @csrf
        @method('PUT')

        <x-ui.input label="後台顯示名稱" name="name" :value="old('name', $locale->name)" required autofocus />
        <x-ui.input label="原生名稱" name="native_name" :value="old('native_name', $locale->native_name)" required />
        <x-ui.input label="短標籤" name="short_label" :value="old('short_label', $locale->short_label)" required />
        <x-ui.input label="排序" name="sort_order" type="number" :value="old('sort_order', $locale->sort_order)" required />

        <label class="flex items-center gap-2 text-sm text-ink-muted">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="size-4 rounded border-border text-accent"
                @checked(old('is_active', $locale->is_active))
                @if ($locale->is_default) disabled @endif
            >
            啟用此語系
        </label>
        @if ($locale->is_default)
            <input type="hidden" name="is_active" value="1">
        @endif
        @error('is_active')
            <p class="text-xs text-danger">{{ $message }}</p>
        @enderror

        <label class="flex items-center gap-2 text-sm text-ink-muted">
            <input
                type="checkbox"
                name="is_content_required"
                value="1"
                class="size-4 rounded border-border text-accent"
                @checked(old('is_content_required', $locale->is_content_required))
            >
            內容翻譯必填
        </label>

        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button type="submit">儲存變更</x-ui.button>
            <x-ui.button href="{{ route('admin.locales.index') }}" variant="ghost">返回列表</x-ui.button>
        </div>
    </form>
@endsection
