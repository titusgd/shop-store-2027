@extends('layouts.admin')

@section('title', '編輯管理者')
@section('page_heading', '編輯管理者')
@section('page_subheading', $admin->email)

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">編輯管理者</h1>
        <p class="mt-1 text-sm text-ink-muted">可調整角色、啟停狀態；密碼留空則不變更。</p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.admins.update', $admin) }}"
        class="max-w-2xl space-y-5 rounded-2xl border border-border bg-surface p-6"
    >
        @csrf
        @method('PUT')

        <x-ui.input label="姓名" name="name" :value="old('name', $admin->name)" required autofocus />
        <x-ui.input label="Email" name="email" type="email" :value="old('email', $admin->email)" required />
        <x-ui.input label="新密碼" name="password" type="password" help="留空表示維持原密碼。" />
        <x-ui.input label="確認新密碼" name="password_confirmation" type="password" />

        <div class="space-y-1.5">
            <label for="role" class="block text-sm font-medium text-ink">角色</label>
            <select
                id="role"
                name="role"
                class="block w-full rounded-lg border border-border bg-surface px-3 py-2.5 text-sm text-ink shadow-sm outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/30"
                required
            >
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role', $admin->role->value) === $role->value)>
                        {{ $role->label() }}
                    </option>
                @endforeach
            </select>
            @error('role')
                <p class="text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        @php
            $editingSelf = auth('admin')->id() === $admin->id;
        @endphp

        <label class="flex items-center gap-2 text-sm text-ink-muted">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="size-4 rounded border-border text-accent focus:ring-accent/30"
                @checked(old('is_active', $admin->is_active))
                @if ($editingSelf) disabled @endif
            >
            啟用此帳號
            @if ($editingSelf)
                <span class="text-xs text-ink-subtle">（目前登入帳號不可於此停用）</span>
            @endif
        </label>
        @error('is_active')
            <p class="text-xs text-danger">{{ $message }}</p>
        @enderror

        @if ($editingSelf)
            <input type="hidden" name="is_active" value="1">
        @endif

        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button type="submit">儲存變更</x-ui.button>
            <x-ui.button href="{{ route('admin.admins.index') }}" variant="ghost">返回列表</x-ui.button>
        </div>
    </form>
@endsection
