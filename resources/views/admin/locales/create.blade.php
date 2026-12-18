@extends('layouts.admin')

@section('title', __('admin.locales.create_title'))
@section('page_heading', __('admin.locales.create_title'))
@section('page_subheading', __('admin.locales.heading'))

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('admin.locales.create_title') }}</h1>
        <p class="mt-1 text-sm text-ink-muted">{{ __('admin.locales.create_hint') }}</p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.locales.store') }}"
        class="max-w-2xl space-y-5 rounded-2xl border border-border bg-surface p-6"
    >
        @csrf

        <x-ui.input :label="__('admin.locales.field_code')" name="code" :value="old('code')" required :help="__('admin.locales.help_code')" autofocus />
        <x-ui.input :label="__('admin.locales.field_laravel')" name="laravel_locale" :value="old('laravel_locale')" required :help="__('admin.locales.help_laravel')" />
        <x-ui.input :label="__('admin.locales.field_name')" name="name" :value="old('name')" required />
        <x-ui.input :label="__('admin.locales.field_native')" name="native_name" :value="old('native_name')" required />
        <x-ui.input :label="__('admin.locales.field_short')" name="short_label" :value="old('short_label')" required :help="__('admin.locales.help_short')" />
        <x-ui.input :label="__('admin.locales.field_sort')" name="sort_order" type="number" :value="old('sort_order', 10)" required />

        <label class="flex items-center gap-2 text-sm text-ink-muted">
            <input type="checkbox" name="is_active" value="1" class="size-4 rounded border-border text-accent" @checked(old('is_active', true))>
            {{ __('admin.locales.is_active') }}
        </label>

        <label class="flex items-center gap-2 text-sm text-ink-muted">
            <input type="checkbox" name="is_content_required" value="1" class="size-4 rounded border-border text-accent" @checked(old('is_content_required'))>
            {{ __('admin.locales.is_content_required') }}
        </label>

        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button type="submit">{{ __('admin.locales.submit_create') }}</x-ui.button>
            <x-ui.button href="{{ route('admin.locales.index') }}" variant="ghost">{{ __('admin.common.cancel') }}</x-ui.button>
        </div>
    </form>
@endsection
