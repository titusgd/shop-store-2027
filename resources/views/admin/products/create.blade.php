@extends('layouts.admin')

@section('title', '新增商品')
@section('page_heading', '新增商品')
@section('page_subheading', '商品與 SKU')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">新增商品</h1>
        <p class="mt-1 text-sm text-ink-muted">繁中名稱必填；至少建立一筆 SKU。多規格可勾選變體模式。</p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.products.store') }}"
        enctype="multipart/form-data"
        class="max-w-3xl space-y-5 rounded-2xl border border-border bg-surface p-6"
    >
        @csrf
        @include('admin.products._form', ['categories' => $categories])

        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button type="submit">建立商品</x-ui.button>
            <x-ui.button href="{{ route('admin.products.index') }}" variant="ghost">取消</x-ui.button>
        </div>
    </form>
@endsection
