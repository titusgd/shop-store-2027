<?php

namespace Tests\Feature\Admin;

use App\Enums\AdminRole;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Currency;
use App\Models\Locale;
use App\Models\OfflinePaymentAccount;
use App\Models\ShippingZone;
use App\Models\SystemSetting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoundationSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_foundation_seeders_are_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, Admin::query()->where('email', 'admin@miaozhua.test')->count());
        $this->assertSame(AdminRole::SuperAdmin, Admin::query()->where('email', 'admin@miaozhua.test')->first()->role);
        $this->assertSame(2, Locale::query()->count());
        $this->assertTrue((bool) Locale::query()->where('code', 'zh-TW')->value('is_default'));
        $this->assertTrue((bool) Locale::query()->where('code', 'zh-CN')->value('is_active'));
        $this->assertSame(2, Currency::query()->count());
        $this->assertSame(4, ShippingZone::query()->count());
        $this->assertSame(3, SystemSetting::query()->count());
        $this->assertSame(2, OfflinePaymentAccount::query()->count());
        $this->assertSame(4, Category::query()->count());
        $this->assertTrue(Category::query()->where('slug', 'earrings')->exists());
        $this->assertTrue(Category::query()->where('slug', 'cat-ear-clips')->whereNotNull('parent_id')->exists());
        $this->assertFalse(ShippingZone::query()->where('code', 'OVERSEAS_OTHER')->value('is_active'));
        $this->assertSame('48', SystemSetting::getValue('payment_due_hours'));
    }
}
