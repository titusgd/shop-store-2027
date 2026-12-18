<?php

namespace Tests\Feature;

use App\Services\LocaleService;
use Database\Seeders\LocaleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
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
            ->assertOk();

        $this->assertSame('zh_CN', App::getLocale());
        $this->assertSame(__('store.cart'), '购物车');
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
