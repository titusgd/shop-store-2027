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

        <title>@yield('title', __('admin.title_suffix'))｜{{ config('app.name', '喵爪') }}</title>

        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="icon" href="{{ asset('favicon-32x32.png') }}" type="image/png" sizes="32x32">

        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link
            href="https://fonts.bunny.net/css?family=inter:400,500,600,700|noto-sans-tc:400,500,600,700&display=swap"
            rel="stylesheet"
        >

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-admin-canvas font-sans text-ink antialiased" data-admin-shell>
        <div class="flex min-h-screen">
            <x-admin.sidebar />

            <div class="flex min-w-0 flex-1 flex-col">
                <x-admin.topbar />

                <main class="flex-1 px-4 py-6 md:px-6 lg:px-8">
                    @if (session('status'))
                        <x-ui.toast :message="session('status')" class="mb-4" />
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        <div
            data-admin-overlay
            class="fixed inset-0 z-30 hidden bg-ink/40 lg:hidden"
            aria-hidden="true"
        ></div>

        @stack('scripts')
    </body>
</html>
