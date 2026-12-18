@extends('layouts.storefront')

@section('title', config('app.name', '喵爪').'｜可愛貓系小飾品')

@section('content')
    @php
        /** @var \Illuminate\Support\Collection<int, \App\Models\Category> $categories */
        /** @var string $categoryLocale */
        /** @var list<string> $categoryTones */

        $products = [
            [
                'name' => '軟萌貓爪耳夾',
                'price' => 'NT$ 320',
                'image' => asset('images/home/product-1.jpg'),
                'sold_out' => false,
            ],
            [
                'name' => '迷你鈴鐺項鍊',
                'price' => 'NT$ 390',
                'image' => asset('images/home/product-2.jpg'),
                'sold_out' => false,
            ],
            [
                'name' => '毛球髮夾組',
                'price' => 'NT$ 280 起',
                'image' => asset('images/home/product-3.jpg'),
                'sold_out' => false,
            ],
            [
                'name' => '喵臉金屬胸針',
                'price' => 'NT$ 260',
                'image' => asset('images/home/product-4.jpg'),
                'sold_out' => true,
            ],
        ];
    @endphp

    {{-- Hero：可愛貓系、品牌主導、full-bleed --}}
    <section class="relative isolate min-h-[100svh] overflow-hidden text-white" aria-label="品牌主視覺">
        <div class="absolute inset-0 -z-10">
            <img
                src="{{ asset('images/home/hero.jpg') }}"
                alt="Q 版橘貓插畫，呼應可愛貓系小飾品"
                class="hero-kenburns h-full w-full object-cover object-[center_28%]"
                width="2400"
                height="1600"
                fetchpriority="high"
            >
            {{-- 不加灰色遮罩，避免染灰；文字對比完全交給深色文案卡 --}}
        </div>

        <div class="store-container flex min-h-[100svh] flex-col justify-end pb-16 pt-28 md:pb-20 md:pt-32">
            <div class="hero-copy max-w-xl">
                <p class="reveal font-display text-4xl font-bold tracking-[0.12em] text-ink md:text-6xl lg:text-7xl">
                    {{ config('app.name', '喵爪') }}
                </p>
                <h1 class="reveal reveal-delay-1 mt-4 max-w-lg font-display text-2xl font-medium leading-snug tracking-[0.02em] text-ink md:text-3xl">
                    可愛小飾品，每天多一點喵能量
                </h1>
                <p class="reveal reveal-delay-2 mt-3 max-w-md text-sm leading-relaxed text-ink/80 md:text-base">
                    貓爪耳飾、鈴鐺項鍊、毛球髮夾——把喵星人可愛裝進日常穿搭。
                </p>
                <div class="reveal reveal-delay-3 mt-6 flex flex-wrap gap-3">
                    <a href="#featured" class="btn-hero-primary">逛逛新品</a>
                    <a href="#categories" class="btn-hero-secondary">看分類</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 精選分類 --}}
    <section id="categories" class="border-b border-border/80 py-16 md:py-20">
        <div class="store-container">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl font-semibold tracking-wide md:text-[1.75rem]">
                        <span class="paw-dot">精選分類</span>
                    </h2>
                    <p class="mt-2 text-sm text-ink-muted">依配戴部位挑一件今天的喵屬性。</p>
                </div>
            </div>

            <div class="mt-8 flex gap-3 overflow-x-auto pb-2 md:grid md:grid-cols-4 md:gap-5 md:overflow-visible md:pb-0">
                @forelse ($categories as $index => $category)
                    @php
                        $name = $category->translatedName($categoryLocale);
                        $note = $category->translation($categoryLocale)?->description
                            ?? $category->translation('zh-TW')?->description;
                        $tone = $categoryTones[$index % count($categoryTones)];
                    @endphp
                    <a
                        id="category-{{ $category->slug }}"
                        href="#featured"
                        class="group min-w-[70%] shrink-0 rounded-2xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent sm:min-w-[45%] md:min-w-0"
                    >
                        <div class="{{ $tone }} aspect-[4/5] overflow-hidden rounded-2xl transition duration-500 group-hover:-translate-y-1 group-hover:shadow-[0_12px_28px_rgba(58,47,53,0.08)]">
                            <div class="flex h-full flex-col justify-end p-5">
                                <span class="font-display text-lg font-semibold text-ink">{{ $name }}</span>
                                @if (filled($note))
                                    <span class="mt-1 text-sm text-ink-muted">{{ $note }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-ink-muted">目前尚未開放分類，請稍後再來逛逛。</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 最新上架 --}}
    <section id="featured" class="py-16 md:py-20">
        <div class="store-container">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl font-semibold tracking-wide md:text-[1.75rem]">
                        <span class="paw-dot">最新上架</span>
                    </h2>
                    <p class="mt-2 text-sm text-ink-muted">本週剛到的可愛小物，先抱走一隻。</p>
                </div>
                <a href="#featured" class="hidden text-sm text-accent transition hover:text-ink sm:inline-flex">
                    查看全部 →
                </a>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-5 xl:grid-cols-4 xl:gap-6">
                @foreach ($products as $product)
                    <article class="group">
                        <div class="relative aspect-[4/5] overflow-hidden rounded-2xl bg-surface-subtle">
                            <img
                                src="{{ $product['image'] }}"
                                alt="{{ $product['name'] }}"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.04]"
                                loading="lazy"
                                width="900"
                                height="1125"
                            >
                            @if ($product['sold_out'])
                                <span class="absolute left-3 top-3 rounded-full bg-surface/95 px-2.5 py-1 text-xs text-ink-muted">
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
    <section id="trust" class="border-t border-border/80 bg-surface/80 py-16 md:py-20">
        <div class="store-container">
            <div class="max-w-2xl">
                <h2 class="font-display text-2xl font-semibold tracking-wide md:text-[1.75rem]">
                    <span class="paw-dot">為什麼選擇喵爪</span>
                </h2>
                <p class="mt-2 text-sm text-ink-muted">專心做可愛貓系小飾品，讓每天都有一點軟萌。</p>
            </div>

            <div class="mt-10 grid gap-8 md:grid-cols-3 md:gap-10">
                <div class="trust-line">
                    <h3 class="text-sm font-semibold text-ink">貓系可愛飾品</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">耳環、項鍊、髮飾與胸針，都以喵星人靈感做出軟萌日常款。</p>
                </div>
                <div class="trust-line">
                    <h3 class="text-sm font-semibold text-ink">細心包裝寄出</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">小件飾品獨立防護，跨境運送也盡量避免刮損與纏結。</p>
                </div>
                <div class="trust-line">
                    <h3 class="text-sm font-semibold text-ink">專人人工對帳</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">第一版採線下匯款，回報憑證後由專人核對，付款更安心。</p>
                </div>
            </div>
        </div>
    </section>
@endsection
