@extends('layouts.admin')

@section('title', '新增分類')
@section('page_heading', '新增分類')
@section('page_subheading', '商品分類')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">新增分類</h1>
        <p class="mt-1 text-sm text-ink-muted">繁中名稱必填；簡中可之後再補。</p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.categories.store') }}"
        enctype="multipart/form-data"
        class="max-w-2xl space-y-5 rounded-2xl border border-border bg-surface p-6"
    >
        @csrf
        @include('admin.categories._form', ['parentOptions' => $parentOptions])

        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button type="submit">建立分類</x-ui.button>
            <x-ui.button href="{{ route('admin.categories.index') }}" variant="ghost">取消</x-ui.button>
        </div>
    </form>
@endsection
