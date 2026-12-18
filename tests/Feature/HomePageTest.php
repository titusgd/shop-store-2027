<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Services\LocaleService;
use Database\Seeders\CategorySeeder;
use Database\Seeders\LocaleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_brand_and_key_sections(): void
    {
        $this->seed(CategorySeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('喵爪', false);
        $response->assertSee('可愛小飾品，每天多一點喵能量', false);
        $response->assertSee('逛逛新品', false);
        $response->assertSee('精選分類', false);
        $response->assertSee('最新上架', false);
        $response->assertSee('為什麼選擇喵爪', false);
        $response->assertSee('貓系可愛飾品', false);
    }

    public function test_home_categories_section_loads_active_roots_from_admin(): void
    {
        $this->seed(CategorySeeder::class);

        Category::query()->where('slug', 'necklaces')->update(['is_active' => false]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('耳環', false)
            ->assertSee('貓耳／毛球耳飾', false)
            ->assertSee('髮飾', false)
            ->assertSee('爪印夾與髮圈', false)
            ->assertSee('category-earrings', false)
            ->assertSee('category-hair-accessories', false)
            ->assertDontSee('category-necklaces', false)
            ->assertDontSee('鈴鐺與鎖骨鏈', false)
            ->assertDontSee('貓耳夾', false)
            ->assertDontSee('胸針／戒指', false);
    }

    public function test_home_categories_follow_storefront_locale(): void
    {
        $this->seed([LocaleSeeder::class, CategorySeeder::class]);

        $this->withSession([LocaleService::SESSION_KEY => 'zh-CN'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('耳环', false)
            ->assertSee('猫耳／毛球耳饰', false)
            ->assertSee('发饰', false)
            ->assertDontSee('貓耳／毛球耳飾', false);
    }

    public function test_home_categories_empty_state_when_none_active(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('目前尚未開放分類', false)
            ->assertDontSee('胸針／戒指', false);
    }
}
