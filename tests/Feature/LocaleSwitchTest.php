<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Locale;
use App\Services\LocaleService;
use Database\Seeders\LocaleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LocaleSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_default_locale_and_shows_switcher(): void
    {
        $this->seed(LocaleSeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('繁中', false)
            ->assertSee('简中', false);

        $this->assertSame('zh_TW', App::getLocale());
    }

    public function test_active_locales_cache_stores_plain_arrays_not_eloquent_collections(): void
    {
        $this->seed(LocaleSeeder::class);
        LocaleService::forgetCache();

        $locales = app(LocaleService::class)->activeLocales();

        $this->assertInstanceOf(Collection::class, $locales);
        $this->assertInstanceOf(Locale::class, $locales->first());

        $cached = Cache::get(LocaleService::CACHE_KEY);

        $this->assertIsArray($cached);
        $this->assertIsArray($cached[0] ?? null);
        $this->assertArrayHasKey('code', $cached[0]);
        $this->assertSame('zh-TW', $cached[0]['code']);
    }

    public function test_corrupt_locale_cache_is_rebuilt_and_admin_login_still_works(): void
    {
        $this->seed(LocaleSeeder::class);

        // Simulate legacy / broken cache payloads (Collection / Incomplete_Class-like).
        Cache::forever(LocaleService::CACHE_KEY, Locale::query()->get());
        Cache::forever(
            LocaleService::LEGACY_CACHE_KEY,
            unserialize('O:32:"App\\Models\\MissingLocaleCacheRow":0:{}'),
        );

        $locales = app(LocaleService::class)->activeLocales();

        $this->assertInstanceOf(Collection::class, $locales);
        $this->assertTrue($locales->every(fn ($locale) => $locale instanceof Locale));
        $this->assertIsArray(Cache::get(LocaleService::CACHE_KEY));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('喵爪後台登入', false);
    }

    public function test_guest_can_switch_locale_via_route(): void
    {
        $this->seed(LocaleSeeder::class);

        $this->from(route('home'))
            ->get(route('locale.switch', 'zh-CN'))
            ->assertRedirect(route('home'))
            ->assertCookie(LocaleService::COOKIE_KEY, 'zh-CN')
            ->assertSessionHas(LocaleService::SESSION_KEY, 'zh-CN');

        $this->withSession([LocaleService::SESSION_KEY => 'zh-CN'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('打开菜单', false)
            ->assertSee('耳环', false)
            ->assertSee('项链', false)
            ->assertSee('切换语言', false);

        $this->assertSame('zh_CN', App::getLocale());
        $this->assertSame(__('store.cart'), '购物车');
    }

    public function test_locale_switch_reloads_admin_ui_strings(): void
    {
        $this->seed(LocaleSeeder::class);

        $this->get(route('locale.switch', [
            'locale' => 'zh-CN',
            'redirect' => route('admin.login'),
        ]))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas(LocaleService::SESSION_KEY, 'zh-CN');

        $this->withSession([LocaleService::SESSION_KEY => 'zh-CN'])
            ->get(route('admin.login'))
            ->assertOk()
            ->assertSee('喵爪后台登录', false)
            ->assertSee('登录后台', false)
            ->assertDontSee('喵爪後台登入', false);

        $this->assertSame('zh_CN', App::getLocale());
    }

    public function test_locale_switch_updates_admin_sidebar_after_login(): void
    {
        $this->seed(LocaleSeeder::class);

        $admin = Admin::factory()->superAdmin()->create();

        $this->actingAs($admin, 'admin')
            ->withSession([LocaleService::SESSION_KEY => 'zh-CN'])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('仪表板', false)
            ->assertSee('运营总览', false)
            ->assertSee('系统设置', false)
            ->assertSee('语言', false)
            ->assertDontSee('營運總覽', false);
    }

    public function test_admin_sticky_topbar_shows_locale_switcher_on_category_create(): void
    {
        $this->seed(LocaleSeeder::class);

        $admin = Admin::factory()->superAdmin()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.categories.create'))
            ->assertOk()
            ->assertSee('繁中', false)
            ->assertSee('简中', false)
            ->assertSee(route('locale.switch', ['locale' => 'zh-TW']), false)
            ->assertSee(route('locale.switch', ['locale' => 'zh-CN']), false)
            ->assertDontSee('hidden sm:inline-flex', false);
    }

    public function test_empty_locale_cache_is_not_sticky_after_seed(): void
    {
        Cache::forever(LocaleService::CACHE_KEY, []);

        $this->assertTrue(app(LocaleService::class)->activeLocales()->isEmpty());

        $this->seed(LocaleSeeder::class);

        $locales = app(LocaleService::class)->activeLocales();

        $this->assertCount(2, $locales);
        $this->assertSame(['zh-TW', 'zh-CN'], $locales->pluck('code')->all());
    }

    public function test_unsupported_locale_returns_not_found(): void
    {
        $this->seed(LocaleSeeder::class);

        $this->get(route('locale.switch', 'fr'))
            ->assertNotFound();
    }

    public function test_query_locale_is_applied_when_supported(): void
    {
        $this->seed(LocaleSeeder::class);

        $this->get(route('home', ['locale' => 'zh-CN']))
            ->assertOk();

        $this->assertSame('zh_CN', App::getLocale());
    }
}
