@extends('layouts.admin')

@section('title', '商品管理')
@section('page_heading', '商品管理')
@section('page_subheading', '多規格 SKU 骨架')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">商品與 SKU</h1>
            <p class="mt-1 text-sm text-ink-muted">此頁為骨架：後續將支援多語系編輯、規格組合與庫存異動稽核。</p>
        </div>
        <x-ui.button variant="secondary" disabled aria-disabled="true">新增商品（即將開放）</x-ui.button>
    </div>

    <div class="overflow-hidden rounded-2xl border border-border bg-surface">
        <div class="border-b border-border px-5 py-4">
            <h2 class="text-sm font-medium text-ink">商品列表</h2>
        </div>
        <div class="px-5 py-16 text-center">
            <p class="text-base font-medium text-ink">尚未建立商品</p>
            <p class="mt-2 text-sm text-ink-muted">商品資料表與 CRUD 將於階段一 B（分類／SKU／庫存）實作。</p>
        </div>
    </div>
@endsection
