@extends('layouts.storefront')

@section('title', config('app.name', '綴光').'｜小飾品')

@section('content')
    @php
        $categories = [
            ['name' => '耳環', 'note' => '耳釘／耳夾／垂墜', 'tone' => 'bg-[#ebe4e8]'],
            ['name' => '項鍊', 'note' => '鎖骨鏈與長鍊', 'tone' => 'bg-[#e6e8ee]'],
            ['name' => '手鍊／手環', 'note' => '細鍊與手鐲', 'tone' => 'bg-[#e9e6ef]'],
            ['name' => '髮飾／戒指', 'note' => '日常點綴配件', 'tone' => 'bg-[#ebe8e4]'],
        ];

        $products = [
            [
                'name' => '水滴珍珠耳環',
                'price' => 'NT$ 480',
                'image' => asset('images/home/product-1.jpg'),
                'sold_out' => false,
            ],
            [
                'name' => '細鍊鎖骨項鍊',
                'price' => 'NT$ 680',
                'image' => asset('images/home/product-2.jpg'),
                'sold_out' => false,
            ],
            [
                'name' => '層次手鍊組',
                'price' => 'NT$ 560 起',
                'image' => asset('images/home/product-3.jpg'),
                'sold_out' => false,
            ],
            [
                'name' => '極簡開口戒指',
                'price' => 'NT$ 420',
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
                alt="柔光下的精緻小飾品特寫"
                class="hero-kenburns h-full w-full object-cover"
                width="2400"
                height="1600"
                fetchpriority="high"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-[#1c1b1f]/80 via-[#1c1b1f]/40 to-[#1c1b1f]/25"></div>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(107,79,92,0.32),transparent_55%)]"></div>
        </div>

        <div class="store-container flex min-h-[100svh] flex-col justify-end pb-16 pt-28 md:pb-20 md:pt-32">
            <div class="max-w-xl">
                <p class="reveal font-display text-4xl font-bold tracking-[0.14em] md:text-6xl lg:text-7xl">
                    {{ config('app.name', '綴光') }}
                </p>
                <h1 class="reveal reveal-delay-1 mt-5 max-w-lg font-display text-2xl font-medium leading-snug tracking-[0.04em] md:text-3xl">
                    小飾品，把日常多點一點光
                </h1>
                <p class="reveal reveal-delay-2 mt-4 max-w-md text-sm leading-relaxed text-white/85 md:text-base">
                    耳環、項鍊、手鍊與髮飾——為穿搭挑一件剛好的點綴。
                </p>
                <div class="reveal reveal-delay-3 mt-8 flex flex-wrap gap-3">
                    <a href="#featured" class="btn-primary">探索新品</a>
                    <a href="#categories" class="btn-ghost">瀏覽飾品</a>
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
                    <p class="mt-2 text-sm text-ink-muted">依配戴部位挑選，從耳尖到指尖慢慢逛。</p>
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
                    <p class="mt-2 text-sm text-ink-muted">本季剛到的小飾品，先從這裡點綴穿搭。</p>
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
                <h2 class="font-display text-2xl font-semibold tracking-wide md:text-[1.75rem]">為什麼選擇綴光</h2>
                <p class="mt-2 text-sm text-ink-muted">專注小飾品，讓每一次配戴都輕盈有感。</p>
            </div>

            <div class="mt-10 grid gap-8 md:grid-cols-3 md:gap-10">
                <div class="trust-line">
                    <h3 class="text-sm font-semibold text-ink">飾品與配件精選</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">耳環、項鍊、手鍊、髮飾與戒指，只上架好搭的日常點綴。</p>
                </div>
                <div class="trust-line">
                    <h3 class="text-sm font-semibold text-ink">細心包裝寄出</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">小件飾品獨立防護包裝，跨境運送也盡量避免刮損與纏結。</p>
                </div>
                <div class="trust-line">
                    <h3 class="text-sm font-semibold text-ink">專人人工對帳</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">第一版採線下匯款，回報憑證後由專人核對，付款更安心。</p>
                </div>
            </div>
        </div>
    </section>
@endsection
