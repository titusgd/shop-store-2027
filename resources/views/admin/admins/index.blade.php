@extends('layouts.admin')

@section('title', '管理者帳號')
@section('page_heading', '管理者帳號')
@section('page_subheading', '限超級管理者維護')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-ink">管理者帳號</h1>
            <p class="mt-1 text-sm text-ink-muted">維護超級管理者與營運人員；停用後無法登入後台。</p>
        </div>
        <x-ui.button href="{{ route('admin.admins.create') }}">新增管理者</x-ui.button>
    </div>

    @if ($errors->has('admin'))
        <x-ui.toast :message="$errors->first('admin')" tone="danger" class="mb-4" />
    @endif

    <form method="GET" action="{{ route('admin.admins.index') }}" class="mb-4 flex flex-wrap gap-3">
        <div class="min-w-[240px] flex-1">
            <x-ui.input
                name="q"
                label="搜尋"
                :value="$search"
                placeholder="姓名或 Email"
            />
        </div>
        <div class="flex items-end gap-2">
            <x-ui.button type="submit" variant="secondary">搜尋</x-ui.button>
            @if ($search !== '')
                <x-ui.button href="{{ route('admin.admins.index') }}" variant="ghost">清除</x-ui.button>
            @endif
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-border bg-surface">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-border bg-admin-canvas/70 text-ink-muted">
                    <tr>
                        <th class="px-5 py-3 font-medium">姓名</th>
                        <th class="px-5 py-3 font-medium">Email</th>
                        <th class="px-5 py-3 font-medium">角色</th>
                        <th class="px-5 py-3 font-medium">狀態</th>
                        <th class="px-5 py-3 font-medium">最近登入</th>
                        <th class="px-5 py-3 font-medium text-right">操作</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($admins as $adminAccount)
                        <tr class="border-b border-border/70 last:border-b-0">
                            <td class="px-5 py-4 font-medium text-ink">{{ $adminAccount->name }}</td>
                            <td class="px-5 py-4 text-ink-muted">{{ $adminAccount->email }}</td>
                            <td class="px-5 py-4">
                                <x-ui.badge :tone="$adminAccount->isSuperAdmin() ? 'accent' : 'neutral'">
                                    {{ $adminAccount->role->label() }}
                                </x-ui.badge>
                            </td>
                            <td class="px-5 py-4">
                                <x-ui.badge :tone="$adminAccount->is_active ? 'success' : 'danger'">
                                    {{ $adminAccount->is_active ? '啟用' : '停用' }}
                                </x-ui.badge>
                            </td>
                            <td class="px-5 py-4 tabular-nums text-ink-muted">
                                @if ($adminAccount->last_login_at)
                                    {{ $adminAccount->last_login_at->timezone(config('app.business_timezone'))->format('Y-m-d H:i') }}
                                    <span class="text-ink-subtle">(UTC+8)</span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $isSelf = auth('admin')->id() === $adminAccount->id;
                                    $toggleLabel = $adminAccount->is_active ? '停用' : '啟用';
                                @endphp
                                <div class="flex justify-end gap-2">
                                    <x-ui.button
                                        href="{{ route('admin.admins.edit', $adminAccount) }}"
                                        variant="ghost"
                                        size="sm"
                                    >
                                        編輯
                                    </x-ui.button>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.admins.toggle-active', $adminAccount) }}"
                                        onsubmit="return confirm(@js('確定要'.$toggleLabel.'此帳號？'))"
                                    >
                                        @csrf
                                        <x-ui.button
                                            type="submit"
                                            size="sm"
                                            :variant="$adminAccount->is_active ? 'danger' : 'secondary'"
                                            :disabled="$isSelf"
                                        >
                                            {{ $toggleLabel }}
                                        </x-ui.button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center text-ink-muted">
                                找不到符合條件的管理者帳號。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($admins->hasPages())
            <div class="border-t border-border px-5 py-4">
                {{ $admins->links() }}
            </div>
        @endif
    </div>
@endsection
