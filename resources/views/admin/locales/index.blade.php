@extends('layouts.admin')

@section('title', '語系管理')
@section('page_heading', '語系管理')
@section('page_subheading', '前台切換與內容翻譯 Tab')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">語系管理</h1>
            <p class="mt-1 text-sm text-ink-muted">
                管理前台可切換語系，並作為後台內容翻譯 Tab 的來源。預設語系與內容必填語系請謹慎調整。
            </p>
        </div>
        <x-ui.button href="{{ route('admin.locales.create') }}">新增語系</x-ui.button>
    </div>

    @if (session('error'))
        <x-ui.toast :message="session('error')" tone="danger" class="mb-4" />
    @endif

    <div class="overflow-hidden rounded-2xl border border-border bg-surface">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-border bg-admin-canvas/70 text-ink-muted">
                    <tr>
                        <th class="px-5 py-3 font-medium">排序</th>
                        <th class="px-5 py-3 font-medium">代碼</th>
                        <th class="px-5 py-3 font-medium">名稱</th>
                        <th class="px-5 py-3 font-medium">短標籤</th>
                        <th class="px-5 py-3 font-medium">標記</th>
                        <th class="px-5 py-3 font-medium">狀態</th>
                        <th class="px-5 py-3 font-medium text-right">操作</th>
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
                                        <x-ui.badge tone="accent">預設</x-ui.badge>
                                    @endif
                                    @if ($locale->is_content_required)
                                        <x-ui.badge tone="warning">內容必填</x-ui.badge>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <x-ui.badge :tone="$locale->is_active ? 'success' : 'danger'">
                                    {{ $locale->is_active ? '啟用' : '停用' }}
                                </x-ui.badge>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <x-ui.button
                                        href="{{ route('admin.locales.edit', $locale) }}"
                                        variant="ghost"
                                        size="sm"
                                    >
                                        編輯
                                    </x-ui.button>
                                    @php
                                        $toggleConfirm = ($locale->is_active ? '確定停用' : '確定啟用').'語系「'.$locale->name.'」？';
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
                                            {{ $locale->is_active ? '停用' : '啟用' }}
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
