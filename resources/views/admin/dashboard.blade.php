@extends('layouts.admin')

@section('title', '儀表板')
@section('page_heading', '儀表板')
@section('page_subheading', '待辦優先總覽')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">營運總覽</h1>
            <p class="mt-1 text-sm text-ink-muted">先完成後台登入與版型；訂單／庫存統計將於後續模組補上。</p>
        </div>
        <x-ui.badge tone="accent">B-01 骨架已就緒</x-ui.badge>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <x-admin.stat-card
                :label="$stat['label']"
                :value="$stat['value']"
                :hint="$stat['hint']"
                :tone="$stat['tone']"
            />
        @endforeach
    </div>

    <section class="mt-8 rounded-2xl border border-border bg-surface p-6">
        <h2 class="text-lg font-semibold text-ink">下一步開發</h2>
        <ul class="mt-4 space-y-2 text-sm text-ink-muted">
            <li>・商品分類／多規格 SKU／庫存稽核（PR #3）</li>
            <li>・配送、匯率、收款帳戶與系統參數 CRUD（PR #2 剩餘）</li>
            <li>・訂單對帳出貨與儀表板真實數據（PR #7）</li>
        </ul>
    </section>
@endsection
