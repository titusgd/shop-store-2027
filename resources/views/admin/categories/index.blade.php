@extends('layouts.admin')

@section('title', __('admin.categories.title'))
@section('page_heading', __('admin.categories.heading'))
@section('page_subheading', __('admin.categories.subheading'))

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('admin.categories.manage') }}</h1>
            <p class="mt-1 text-sm text-ink-muted">{{ __('admin.categories.hint') }}</p>
        </div>
        <x-ui.button href="{{ route('admin.categories.create') }}">{{ __('admin.categories.add') }}</x-ui.button>
    </div>

    <form method="GET" action="{{ route('admin.categories.index') }}" class="mb-4 flex flex-wrap gap-3">
        <div class="min-w-[240px] flex-1">
            <x-ui.input
                name="q"
                :label="__('admin.categories.search')"
                :value="$search"
                :placeholder="__('admin.categories.search_placeholder')"
            />
        </div>
        <div class="flex items-end gap-2">
            <x-ui.button type="submit" variant="secondary">{{ __('admin.categories.search') }}</x-ui.button>
            @if ($search !== '')
                <x-ui.button href="{{ route('admin.categories.index') }}" variant="ghost">{{ __('admin.categories.clear') }}</x-ui.button>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-border bg-surface">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-border bg-admin-canvas/70 text-ink-muted">
                    <tr>
                        <th class="px-5 py-3 font-medium">排序</th>
                        <th class="px-5 py-3 font-medium">圖片</th>
                        <th class="px-5 py-3 font-medium">名稱</th>
                        <th class="px-5 py-3 font-medium">Slug</th>
                        <th class="px-5 py-3 font-medium">層級</th>
                        <th class="px-5 py-3 font-medium">狀態</th>
                        <th class="px-5 py-3 font-medium">商品數</th>
                        <th class="px-5 py-3 font-medium text-right">操作</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr class="border-b border-border/70 last:border-b-0">
                            <td class="px-5 py-4 tabular-nums text-ink-muted">{{ $category->sort_order }}</td>
                            <td class="px-5 py-4">
                                @if ($category->imageUrl())
                                    <img
                                        src="{{ $category->imageUrl() }}"
                                        alt="{{ $category->translatedName() }}"
                                        class="size-12 rounded-lg object-cover ring-1 ring-border"
                                    >
                                @else
                                    <span class="inline-flex size-12 items-center justify-center rounded-lg bg-admin-canvas text-xs text-ink-subtle ring-1 ring-border">無</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-ink">{{ $category->translatedName() }}</p>
                                @if ($zhCn = $category->translation('zh-CN')?->name)
                                    <p class="mt-0.5 text-xs text-ink-subtle">简：{{ $zhCn }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 font-mono text-xs text-ink-muted">{{ $category->slug }}</td>
                            <td class="px-5 py-4 text-ink-muted">
                                @if ($category->isRoot())
                                    主分類
                                    @if ($category->children_count > 0)
                                        <span class="text-ink-subtle">（{{ $category->children_count }} 個子分類）</span>
                                    @endif
                                @else
                                    子分類
                                    <span class="block text-xs text-ink-subtle">
                                        上層：{{ $category->parent?->translatedName() ?? '—' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <x-ui.badge :tone="$category->is_active ? 'success' : 'danger'">
                                    {{ $category->is_active ? '啟用' : '停用' }}
                                </x-ui.badge>
                            </td>
                            <td class="px-5 py-4 tabular-nums text-ink-muted">{{ $category->products_count }}</td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @php
                                    $toggleLabel = $category->is_active ? '停用' : '啟用';
                                @endphp
                                <div class="flex flex-nowrap items-center justify-end gap-2">
                                    <x-ui.button
                                        href="{{ route('admin.categories.edit', $category) }}"
                                        variant="ghost"
                                        size="sm"
                                    >
                                        編輯
                                    </x-ui.button>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.categories.toggle-active', $category) }}"
                                        class="shrink-0"
                                        onsubmit="return confirm(@js('確定要'.$toggleLabel.'此分類？'))"
                                    >
                                        @csrf
                                        <x-ui.button
                                            type="submit"
                                            size="sm"
                                            :variant="$category->is_active ? 'secondary' : 'secondary'"
                                        >
                                            {{ $toggleLabel }}
                                        </x-ui.button>
                                    </form>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.categories.destroy', $category) }}"
                                        class="shrink-0"
                                        onsubmit="return confirm(@js('確定刪除分類「'.$category->translatedName().'」？'))"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.button type="submit" size="sm" variant="danger">刪除</x-ui.button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center text-ink-muted">
                                尚未建立分類，或找不到符合條件的結果。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="border-t border-border px-5 py-4">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
