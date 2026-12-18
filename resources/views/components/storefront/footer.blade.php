<footer class="border-t border-border bg-surface-subtle">
    <div class="store-container grid gap-10 py-14 md:grid-cols-3">
        <div>
            <p class="font-display text-xl font-bold tracking-[0.08em]">{{ config('app.name', '間選') }}</p>
            <p class="mt-3 max-w-xs text-sm leading-relaxed text-ink-muted">
                單一品牌自營選物店。我們精選常溫生活好物，以簡潔體驗陪伴你的日常。
            </p>
        </div>

        <div>
            <h2 class="text-sm font-semibold tracking-wide text-ink">商品分類</h2>
            <ul class="mt-4 space-y-2 text-sm text-ink-muted">
                <li><a href="#categories" class="transition hover:text-ink">居家織品</a></li>
                <li><a href="#categories" class="transition hover:text-ink">餐桌器物</a></li>
                <li><a href="#categories" class="transition hover:text-ink">香氛沐浴</a></li>
                <li><a href="#featured" class="transition hover:text-ink">本季新品</a></li>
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

    <div class="border-t border-border">
        <div class="store-container flex flex-col gap-2 py-5 text-xs text-ink-subtle sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ now()->timezone('Asia/Taipei')->year }} {{ config('app.name', '間選') }}. 保留所有權利。</p>
            <p>購物平台 2027 · MVP 前台首頁</p>
        </div>
    </div>
</footer>
