@php
    $htmlLang = match (app()->getLocale()) {
        'zh_CN' => 'zh-Hans',
        'zh_TW' => 'zh-Hant',
        default => str_replace('_', '-', app()->getLocale()),
    };
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ __('admin.login.title') }}｜{{ config('app.name', '喵爪') }}</title>

        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link
            href="https://fonts.bunny.net/css?family=inter:400,500,600,700|noto-sans-tc:400,500,600,700&display=swap"
            rel="stylesheet"
        >

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-admin-canvas font-sans text-ink antialiased">
        <div class="relative flex min-h-screen items-center justify-center px-4 py-10">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(196,95,111,0.12),_transparent_55%)]"></div>

            <div class="relative w-full max-w-md rounded-3xl border border-border bg-surface p-8 shadow-[0_24px_48px_rgba(31,31,29,0.08)]">
                <div class="mb-6 flex justify-end">
                    <x-locale-switcher compact />
                </div>

                <div class="mb-8 text-center">
                    <div class="mx-auto mb-4 inline-flex size-12 items-center justify-center rounded-2xl bg-admin-sidebar text-lg font-semibold text-white">
                        {{ __('admin.brand_mark') }}
                    </div>
                    <h1 class="text-2xl font-semibold tracking-tight">{{ __('admin.login.heading') }}</h1>
                    <p class="mt-2 text-sm text-ink-muted">{{ __('admin.login.subtitle') }}</p>
                </div>

                @if ($errors->any())
                    <x-ui.toast :message="$errors->first()" tone="danger" class="mb-5" />
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
                    @csrf

                    <x-ui.input
                        :label="__('admin.login.email')"
                        name="email"
                        type="email"
                        :value="old('email')"
                        autocomplete="username"
                        required
                        autofocus
                    />

                    <x-ui.input
                        :label="__('admin.login.password')"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                    />

                    <label class="flex items-center gap-2 text-sm text-ink-muted">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="size-4 rounded border-border text-accent focus:ring-accent/30"
                            @checked(old('remember'))
                        >
                        {{ __('admin.login.remember') }}
                    </label>

                    <x-ui.button type="submit" class="w-full">{{ __('admin.login.submit') }}</x-ui.button>
                </form>

                <p class="mt-6 text-center text-xs text-ink-subtle">
                    {{ __('admin.login.seed_hint') }}
                </p>
            </div>
        </div>
    </body>
</html>
