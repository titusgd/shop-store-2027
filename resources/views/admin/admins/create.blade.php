@extends('layouts.admin')

@section('title', '新增管理者')
@section('page_heading', '新增管理者')
@section('page_subheading', '建立後台帳號')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-ink">新增管理者</h1>
        <p class="mt-1 text-sm text-ink-muted">僅超級管理者可建立帳號並指定角色。</p>
    </div>

    <form
        method="POST"
        action="{{ route('admin.admins.store') }}"
        class="max-w-2xl space-y-5 rounded-2xl border border-border bg-surface p-6"
    >
        @csrf

        <x-ui.input label="姓名" name="name" :value="old('name')" required autofocus />
        <x-ui.input label="Email" name="email" type="email" :value="old('email')" required />
        <x-ui.input label="密碼" name="password" type="password" required help="至少 8 碼。" />
        <x-ui.input label="確認密碼" name="password_confirmation" type="password" required />

        <div class="space-y-1.5">
            <label for="role" class="block text-sm font-medium text-ink">角色</label>
            <select
                id="role"
                name="role"
                class="block w-full rounded-lg border border-border bg-surface px-3 py-2.5 text-sm text-ink shadow-sm outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/30"
                required
            >
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role', 'operator') === $role->value)>
                        {{ $role->label() }}
                    </option>
                @endforeach
            </select>
            @error('role')
                <p class="text-xs text-danger">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-ink-muted">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="size-4 rounded border-border text-accent focus:ring-accent/30"
                @checked(old('is_active', true))
            >
            啟用此帳號
        </label>

        <div class="flex flex-wrap gap-3 pt-2">
            <x-ui.button type="submit">建立帳號</x-ui.button>
            <x-ui.button href="{{ route('admin.admins.index') }}" variant="ghost">取消</x-ui.button>
        </div>
    </form>
@endsection
