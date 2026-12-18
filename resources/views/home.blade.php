@extends('layouts.storefront')

@section('title', config('app.name', '間選').'｜生活選物')

@section('content')
    @php
        $categories = [
            ['name' => '居家織品', 'note' => '床品與布料', 'tone' => 'bg-[#d9e2dc]'],
            ['name' => '餐桌器物', 'note' => '杯盤與器皿', 'tone' => 'bg-[#e4ddd4]'],
            ['name' => '香氛沐浴', 'note' => '氣味與日常', 'tone' => 'bg-[#dce3e8]'],
            ['name' => '收納文具', 'note' => '桌面整理', 'tone' => 'bg-[#e8e4dc]'],
        ];

        $products = [
            [
                'name' => '亞麻靠墊套',
                'price' => 'NT$ 980',
                'image' => asset('images/home/product-1.jpg'),
                'sold_out' => false,
            ],
            [
                'name' => '溫感陶瓷咖啡杯',
                'price' => 'NT$ 560',
                'image' => asset('images/home/product-2.jpg'),
                'sold_out' => false,
            ],
            [
                'name' => '木質托盤組',
                'price' => 'NT$ 1,280 起',
                'image' => asset('images/home/product-3.jpg'),
                'sold_out' => false,
            ],
            [
                'name' => '霧面玻璃花器',
                'price' => 'NT$ 720',
                'image' => asset('images/home/product-4.jpg'),
                'sold_out' => true,
            ],
        ];
    @endphp

    {{-- Hero：單一構圖、品牌主導、full-bleed --}}
    <section class="relative isolate min-h-[100svh] overflow-hidden text-white" aria-label="品牌主視覺">
        <div class="absolute inset-0 -z-10">
            <img
                src="{{ asset('images/home/hero.jpg') }}"
                alt="柔和日光下的居家選物場景"
                class="hero-kenburns h-full w-full object-cover"
                width="2400"
                height="1600"
                fetchpriority="high"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-[#1f1f1d]/78 via-[#1f1f1d]/35 to-[#1f1f1d]/20"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(79,107,90,0.28),transparent_55%)]"></div>
        </div>

        <div class="store-container flex min-h-[100svh] flex-col justify-end pb-16 pt-28 md:pb-20 md:pt-32">
            <div class="max-w-xl">
                <p class="reveal font-display text-4xl font-bold tracking-[0.14em] md:text-6xl lg:text-7xl">
                    {{ config('app.name', '間選') }}
                </p>
                <h1 class="reveal reveal-delay-1 mt-5 max-w-lg font-display text-2xl font-medium leading-snug tracking-[0.04em] md:text-3xl">
                    生活選物，從一件剛好的東西開始
                </h1>
                <p class="reveal reveal-delay-2 mt-4 max-w-md text-sm leading-relaxed text-white/85 md:text-base">
                    精選常溫生活好物，以留白與質感陪你把日常打理得更舒服。
                </p>
                <div class="reveal reveal-delay-3 mt-8 flex flex-wrap gap-3">
                    <a href="#featured" class="btn-primary">探索新品</a>
                    <a href="#categories" class="btn-ghost">瀏覽分類</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 精選分類 --}}
    <section id="categories" class="border-b border-border bg-bg py-16 md:py-20">
        <div class="store-container">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl font-semibold tracking-wide md:text-[1.75rem]">精選分類</h2>
                    <p class="mt-2 text-sm text-ink-muted">從居家到餐桌，依生活場景慢慢逛。</p>
                </div>
            </div>

            <div class="mt-8 flex gap-3 overflow-x-auto pb-2 md:grid md:grid-cols-4 md:gap-5 md:overflow-visible md:pb-0">
                @foreach ($categories as $category)
                    <a
                        href="#featured"
                        class="group min-w-[70%] shrink-0 rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent sm:min-w-[45%] md:min-w-0"
                    >
                        <div class="{{ $category['tone'] }} aspect-[4/5] overflow-hidden rounded-lg transition duration-500 group-hover:brightness-[0.97]">
                            <div class="flex h-full flex-col justify-end p-5">
                                <span class="font-display text-lg font-semibold text-ink">{{ $category['name'] }}</span>
                                <span class="mt-1 text-sm text-ink-muted">{{ $category['note'] }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 最新上架 --}}
    <section id="featured" class="bg-bg py-16 md:py-20">
        <div class="store-container">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl font-semibold tracking-wide md:text-[1.75rem]">最新上架</h2>
                    <p class="mt-2 text-sm text-ink-muted">本季剛到的常溫好物，先從這裡開始挑。</p>
                </div>
                <a href="#featured" class="hidden text-sm text-accent transition hover:text-ink sm:inline-flex">
                    查看全部 →
                </a>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-5 xl:grid-cols-4 xl:gap-6">
                @foreach ($products as $product)
                    <article class="group">
                        <div class="relative aspect-[4/5] overflow-hidden rounded-lg bg-surface-subtle">
                            <img
                                src="{{ $product['image'] }}"
                                alt="{{ $product['name'] }}"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.03]"
                                loading="lazy"
                                width="900"
                                height="1125"
                            >
                            @if ($product['sold_out'])
                                <span class="absolute left-3 top-3 rounded-full bg-surface/90 px-2.5 py-1 text-xs text-ink-muted">
                                    已售完
                                </span>
                            @endif
                        </div>
                        <h3 class="mt-3 line-clamp-2 text-sm font-medium leading-snug text-ink md:text-[15px]">
                            {{ $product['name'] }}
                        </h3>
                        <p class="mt-1 text-[15px] font-semibold tabular-nums text-ink">{{ $product['price'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="mt-8 sm:hidden">
                <a href="#featured" class="text-sm text-accent">查看全部 →</a>
            </div>
        </div>
    </section>

    {{-- 品牌理念／購物保障 --}}
    <section id="trust" class="border-t border-border bg-surface py-16 md:py-20">
        <div class="store-container">
            <div class="max-w-2xl">
                <h2 class="font-display text-2xl font-semibold tracking-wide md:text-[1.75rem]">為什麼選擇間選</h2>
                <p class="mt-2 text-sm text-ink-muted">少而精的選物節奏，讓購買決策更安心。</p>
            </div>

            <div class="mt-10 grid gap-8 md:grid-cols-3 md:gap-10">
                <div class="trust-line">
                    <h3 class="text-sm font-semibold text-ink">精選常溫好物</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">只上架經過挑選的生活物件，讓商品本身說話。</p>
                </div>
                <div class="trust-line">
                    <h3 class="text-sm font-semibold text-ink">兩岸跨境配送</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">支援台灣與中國大陸收件，結帳時清楚標示運費與清關提醒。</p>
                </div>
                <div class="trust-line">
                    <h3 class="text-sm font-semibold text-ink">專人人工對帳</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">第一版採線下匯款，回報憑證後由專人核對，降低付款焦慮。</p>
                </div>
            </div>
        </div>
    </section>
@endsection
