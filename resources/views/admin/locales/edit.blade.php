@extends('layouts.admin')

@section('title', __('admin.locales.edit_title'))
@section('page_heading', __('admin.locales.edit_title'))
@section('page_subheading', $locale->code)

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('admin.locales.edit_title') }}</h1>
        <p class="mt-1 text-sm text-ink-muted">
            {{ __('admin.locales.code_fixed', ['code' => $locale->code, 'laravel' => $locale->laravel_locale]) }}
            @if ($locale->is_default)
                · {{ __('admin.locales.default_locked') }}
            @endif
        </p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.locales.update', $locale) }}"
        class="max-w-2xl space-y-5 rounded-2xl border border-border bg-surface p-6"
    >
        @csrf
        @method('PUT')

        <x-ui.input :label="__('admin.locales.field_name')" name="name" :value="old('name', $locale->name)" required autofocus />
        <x-ui.input :label="__('admin.locales.field_native')" name="native_name" :value="old('native_name', $locale->native_name)" required />
        <x-ui.input :label="__('admin.locales.field_short')" name="short_label" :value="old('short_label', $locale->short_label)" required />
        <x-ui.input :label="__('admin.locales.field_sort')" name="sort_order" type="number" :value="old('sort_order', $locale->sort_order)" required />

        <label class="flex items-center gap-2 text-sm text-ink-muted">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="size-4 rounded border-border text-accent"
                @checked(old('is_active', $locale->is_active))
                @if ($locale->is_default) disabled @endif
            >
            {{ __('admin.locales.is_active_edit') }}
        </label>
        @if ($locale->is_default)
            <input type="hidden" name="is_active" value="1">
        @endif
        @error('is_active')
            <p class="text-xs text-danger">{{ $message }}</p>
        @enderror

        <label class="flex items-center gap-2 text-sm text-ink-muted">
            <input
                type="checkbox"
                name="is_content_required"
                value="1"
                class="size-4 rounded border-border text-accent"
                @checked(old('is_content_required', $locale->is_content_required))
            >
            {{ __('admin.locales.is_content_required_edit') }}
        </label>

        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button type="submit">{{ __('admin.common.save') }}</x-ui.button>
            <x-ui.button href="{{ route('admin.locales.index') }}" variant="ghost">{{ __('admin.locales.back_list') }}</x-ui.button>
        </div>
    </form>
@endsection
