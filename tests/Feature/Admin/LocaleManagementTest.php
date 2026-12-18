<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Locale;
use App\Services\LocaleService;
use Database\Seeders\LocaleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_cannot_access_locale_admin(): void
    {
        $operator = Admin::factory()->operator()->create();

        $this->actingAs($operator, 'admin')
            ->get(route('admin.locales.index'))
            ->assertForbidden();
    }

    public function test_super_admin_can_list_seeded_locales(): void
    {
        $this->seed(LocaleSeeder::class);
        $admin = Admin::factory()->superAdmin()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.locales.index'))
            ->assertOk()
            ->assertSee('語系管理', false)
            ->assertSee('繁體中文', false)
            ->assertSee('簡體中文', false);
    }

    public function test_super_admin_can_create_locale(): void
    {
        $this->seed(LocaleSeeder::class);
        $admin = Admin::factory()->superAdmin()->create();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.locales.store'), [
                'code' => 'en',
                'laravel_locale' => 'en',
                'name' => 'English',
                'native_name' => 'English',
                'short_label' => 'EN',
                'sort_order' => 10,
                'is_active' => '1',
                'is_content_required' => '0',
            ])
            ->assertRedirect(route('admin.locales.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('locales', [
            'code' => 'en',
            'laravel_locale' => 'en',
            'is_default' => false,
            'is_active' => true,
        ]);
    }

    public function test_super_admin_can_update_locale(): void
    {
        $this->seed(LocaleSeeder::class);
        $admin = Admin::factory()->superAdmin()->create();
        $locale = Locale::query()->where('code', 'zh-CN')->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->put(route('admin.locales.update', $locale), [
                'name' => '简体中文（修订）',
                'native_name' => '简体中文',
                'short_label' => '简中',
                'sort_order' => 5,
                'is_active' => '1',
                'is_content_required' => '1',
            ])
            ->assertRedirect(route('admin.locales.index'));

        $locale->refresh();

        $this->assertSame('简体中文（修订）', $locale->name);
        $this->assertTrue($locale->is_content_required);
        $this->assertSame(5, $locale->sort_order);
    }

    public function test_default_locale_cannot_be_deactivated(): void
    {
        $this->seed(LocaleSeeder::class);
        $admin = Admin::factory()->superAdmin()->create();
        $locale = Locale::query()->where('code', 'zh-TW')->firstOrFail();

        $this->actingAs($admin, 'admin')
            ->from(route('admin.locales.index'))
            ->post(route('admin.locales.toggle-active', $locale))
            ->assertRedirect(route('admin.locales.index'))
            ->assertSessionHas('error');

        $this->assertTrue($locale->fresh()->is_active);
    }

    public function test_content_locales_come_from_active_locales(): void
    {
        $this->seed(LocaleSeeder::class);

        Locale::query()->where('code', 'zh-CN')->update(['is_active' => false]);
        LocaleService::forgetCache();

        $codes = app(LocaleService::class)->contentLocales()->pluck('code')->all();

        $this->assertSame(['zh-TW'], $codes);
    }
}
