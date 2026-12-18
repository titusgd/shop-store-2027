@extends('layouts.admin')

@section('title', '商品分類')
@section('page_heading', '商品分類')
@section('page_subheading', '多語系分類骨架')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">分類管理</h1>
            <p class="mt-1 text-sm text-ink-muted">支援一至兩層分類、排序與繁／簡翻譯；刪除保護將於下一 PR 實作。</p>
        </div>
        <x-ui.button variant="secondary" disabled aria-disabled="true">新增分類（即將開放）</x-ui.button>
    </div>

    <div class="overflow-hidden rounded-2xl border border-border bg-surface">
        <div class="border-b border-border px-5 py-4">
            <h2 class="text-sm font-medium text-ink">分類列表</h2>
        </div>
        <div class="px-5 py-16 text-center">
            <p class="text-base font-medium text-ink">尚未建立分類</p>
            <p class="mt-2 text-sm text-ink-muted">`categories` 與翻譯表將於 PR #3 一併落地。</p>
        </div>
    </div>
@endsection
