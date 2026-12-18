@extends('layouts.admin')

@section('title', $title)
@section('page_heading', $title)
@section('page_subheading', __('admin.common.coming_soon_subheading'))

@section('content')
    <div class="rounded-2xl border border-dashed border-border bg-surface px-6 py-16 text-center">
        <x-ui.badge tone="warning">{{ __('admin.common.coming_soon_badge') }}</x-ui.badge>
        <h1 class="mt-4 text-2xl font-semibold tracking-tight text-ink">{{ $title }}</h1>
        <p class="mx-auto mt-3 max-w-xl text-sm text-ink-muted">{{ $description }}</p>
        <div class="mt-8">
            <x-ui.button href="{{ route('admin.dashboard') }}" variant="secondary">{{ __('admin.common.back_dashboard') }}</x-ui.button>
        </div>
    </div>
@endsection
