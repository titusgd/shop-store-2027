<footer class="border-t border-border/80 bg-surface-subtle/80">
    <div class="store-container grid gap-10 py-14 md:grid-cols-3">
        <div>
            <p class="font-display text-xl font-bold tracking-[0.06em]">{{ config('app.name', '喵爪') }}</p>
            <p class="mt-3 max-w-xs text-sm leading-relaxed text-ink-muted">
                可愛貓系小飾品店。專精耳環、項鍊、髮飾與喵系配件，把軟萌日常戴上身。
            </p>
        </div>

        <div>
            <h2 class="text-sm font-semibold tracking-wide text-ink">商品分類</h2>
            <ul class="mt-4 space-y-2 text-sm text-ink-muted">
                @forelse (($categories ?? collect()) as $category)
                    <li>
                        <a
                            href="#category-{{ $category->slug }}"
                            class="transition hover:text-accent"
                        >
                            {{ $category->translatedName($categoryLocale ?? 'zh-TW') }}
                        </a>
                    </li>
                @empty
                    <li class="text-ink-subtle">分類準備中</li>
                @endforelse
                <li><a href="#featured" class="transition hover:text-accent">本週新品</a></li>
            </ul>
        </div>

        <div>
            <h2 class="text-sm font-semibold tracking-wide text-ink">購物須知</h2>
            <ul class="mt-4 space-y-2 text-sm text-ink-muted">
                <li>支援台灣與中國大陸跨境配送</li>
                <li>第一版採線下匯款與人工對帳</li>
                <li>繁中／簡中、TWD／CNY 即將開放切換</li>
                <li>客服信箱：hello@example.com</li>
            </ul>
        </div>
    </div>

    <div class="border-t border-border/80">
        <div class="store-container flex flex-col gap-2 py-5 text-xs text-ink-subtle sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ now()->timezone('Asia/Taipei')->year }} {{ config('app.name', '喵爪') }}. 保留所有權利。</p>
            <p>購物平台 2027 · 可愛貓系小飾品首頁</p>
        </div>
    </div>
</footer>
