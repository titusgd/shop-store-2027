@extends('layouts.admin')

@section('title', '編輯分類')
@section('page_heading', '編輯分類')
@section('page_subheading', $category->translatedName())

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">編輯分類</h1>
        <p class="mt-1 text-sm text-ink-muted">調整翻譯、排序、啟停用或父分類。</p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.categories.update', $category) }}"
        enctype="multipart/form-data"
        class="max-w-2xl space-y-5 rounded-2xl border border-border bg-surface p-6"
    >
        @csrf
        @method('PUT')
        @include('admin.categories._form', [
            'category' => $category,
            'parentOptions' => $parentOptions,
        ])

        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button type="submit">儲存變更</x-ui.button>
            <x-ui.button href="{{ route('admin.categories.index') }}" variant="ghost">返回列表</x-ui.button>
        </div>
    </form>
@endsection
