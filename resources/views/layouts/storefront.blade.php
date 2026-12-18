<!DOCTYPE html>
<html lang="zh-Hant">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $metaDescription ?? '間選｜日系生活選物，為日常挑一件剛好的東西。' }}">

        <title>@yield('title', config('app.name', '間選'))</title>

        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link
            href="https://fonts.bunny.net/css?family=noto-sans-tc:400,500,600,700|zen-kaku-gothic-new:500,700&display=swap"
            rel="stylesheet"
        >

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-bg text-ink">
        <a
            href="#main"
            class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[60] focus:rounded-md focus:bg-surface focus:px-4 focus:py-2 focus:shadow-[0_8px_24px_rgba(31,31,29,0.08)]"
        >
            跳至主要內容
        </a>

        <x-storefront.header />

        <main id="main">
            @yield('content')
        </main>

        <x-storefront.footer />
    </body>
</html>
