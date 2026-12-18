@extends('layouts.admin')

@section('title', __('admin.dashboard.title'))
@section('page_heading', __('admin.dashboard.heading'))
@section('page_subheading', __('admin.dashboard.subheading'))

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('admin.dashboard.overview') }}</h1>
            <p class="mt-1 text-sm text-ink-muted">{{ __('admin.dashboard.overview_hint') }}</p>
        </div>
        <x-ui.badge tone="accent">{{ __('admin.dashboard.badge') }}</x-ui.badge>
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
        <h2 class="text-lg font-semibold text-ink">{{ __('admin.dashboard.next_steps') }}</h2>
        <ul class="mt-4 space-y-2 text-sm text-ink-muted">
            <li>・商品分類／多規格 SKU／庫存稽核（已開放商品管理）</li>
            <li>・配送、匯率、收款帳戶與系統參數 CRUD（PR #2 剩餘）</li>
            <li>・訂單對帳出貨與儀表板真實數據（PR #7）</li>
        </ul>
    </section>
@endsection
