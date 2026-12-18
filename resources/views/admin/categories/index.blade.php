@extends('layouts.admin')

@section('title', __('admin.categories.title'))
@section('page_heading', __('admin.categories.heading'))
@section('page_subheading', __('admin.categories.subheading'))

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('admin.categories.manage') }}</h1>
            <p class="mt-1 text-sm text-ink-muted">{{ __('admin.categories.hint') }}</p>
        </div>
        <x-ui.button variant="secondary" disabled aria-disabled="true">{{ __('admin.categories.add_soon') }}</x-ui.button>
    </div>

    <div class="overflow-hidden rounded-2xl border border-border bg-surface">
        <div class="border-b border-border px-5 py-4">
            <h2 class="text-sm font-medium text-ink">{{ __('admin.categories.list') }}</h2>
        </div>
        <div class="px-5 py-16 text-center">
            <p class="text-base font-medium text-ink">{{ __('admin.categories.empty') }}</p>
            <p class="mt-2 text-sm text-ink-muted">{{ __('admin.categories.empty_hint') }}</p>
        </div>
    </div>
@endsection
