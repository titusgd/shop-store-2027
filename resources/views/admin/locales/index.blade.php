@extends('layouts.admin')

@section('title', __('admin.locales.title'))
@section('page_heading', __('admin.locales.heading'))
@section('page_subheading', __('admin.locales.subheading'))

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('admin.locales.heading') }}</h1>
            <p class="mt-1 text-sm text-ink-muted">{{ __('admin.locales.intro') }}</p>
        </div>
        <x-ui.button href="{{ route('admin.locales.create') }}">{{ __('admin.locales.add') }}</x-ui.button>
    </div>

    @if (session('error'))
        <x-ui.toast :message="session('error')" tone="danger" class="mb-4" />
    @endif

    <div class="overflow-hidden rounded-2xl border border-border bg-surface">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-border bg-admin-canvas/70 text-ink-muted">
                    <tr>
                        <th class="px-5 py-3 font-medium">{{ __('admin.locales.sort') }}</th>
                        <th class="px-5 py-3 font-medium">{{ __('admin.locales.code') }}</th>
                        <th class="px-5 py-3 font-medium">{{ __('admin.locales.name') }}</th>
                        <th class="px-5 py-3 font-medium">{{ __('admin.locales.short_label') }}</th>
                        <th class="px-5 py-3 font-medium">{{ __('admin.locales.flags') }}</th>
                        <th class="px-5 py-3 font-medium">{{ __('admin.common.status') }}</th>
                        <th class="px-5 py-3 font-medium text-right">{{ __('admin.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($locales as $locale)
                        <tr class="border-b border-border/70 last:border-b-0">
                            <td class="px-5 py-4 tabular-nums text-ink-muted">{{ $locale->sort_order }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-ink">{{ $locale->code }}</td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-ink">{{ $locale->name }}</p>
                                <p class="text-xs text-ink-subtle">{{ $locale->native_name }} · Laravel {{ $locale->laravel_locale }}</p>
                            </td>
                            <td class="px-5 py-4 text-ink-muted">{{ $locale->short_label }}</td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @if ($locale->is_default)
                                        <x-ui.badge tone="accent">{{ __('admin.locales.default_badge') }}</x-ui.badge>
                                    @endif
                                    @if ($locale->is_content_required)
                                        <x-ui.badge tone="warning">{{ __('admin.locales.required_badge') }}</x-ui.badge>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <x-ui.badge :tone="$locale->is_active ? 'success' : 'danger'">
                                    {{ $locale->is_active ? __('admin.common.active') : __('admin.common.inactive') }}
                                </x-ui.badge>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <x-ui.button
                                        href="{{ route('admin.locales.edit', $locale) }}"
                                        variant="ghost"
                                        size="sm"
                                    >
                                        {{ __('admin.common.edit') }}
                                    </x-ui.button>
                                    @php
                                        $toggleConfirm = __(
                                            $locale->is_active ? 'admin.locales.confirm_disable' : 'admin.locales.confirm_enable',
                                            ['name' => $locale->name],
                                        );
                                    @endphp
                                    <form
                                        method="POST"
                                        action="{{ route('admin.locales.toggle-active', $locale) }}"
                                        onsubmit="return confirm(@js($toggleConfirm))"
                                    >
                                        @csrf
                                        <x-ui.button
                                            type="submit"
                                            size="sm"
                                            variant="secondary"
                                            :disabled="$locale->is_default"
                                        >
                                            {{ $locale->is_active ? __('admin.common.disable') : __('admin.common.enable') }}
                                        </x-ui.button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
