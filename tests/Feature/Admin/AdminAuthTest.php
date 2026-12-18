<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_login_page(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('喵爪後台登入', false);
    }

    public function test_admin_can_login_and_reach_dashboard(): void
    {
        $admin = Admin::factory()->superAdmin()->create([
            'email' => 'boss@miaozhua.test',
            'password' => 'password',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'boss@miaozhua.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('營運總覽', false)
            ->assertSee('待對帳訂單', false);
    }

    public function test_inactive_admin_cannot_login(): void
    {
        Admin::factory()->inactive()->create([
            'email' => 'paused@miaozhua.test',
            'password' => 'password',
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'paused@miaozhua.test',
                'password' => 'password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_operator_is_forbidden_from_super_admin_settings(): void
    {
        $operator = Admin::factory()->operator()->create();

        $this->actingAs($operator, 'admin')
            ->get(route('admin.currencies.index'))
            ->assertForbidden();
    }

    public function test_super_admin_can_open_settings_placeholder(): void
    {
        $admin = Admin::factory()->superAdmin()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.currencies.index'))
            ->assertOk()
            ->assertSee('幣別與匯率', false);
    }

    public function test_admin_can_open_product_and_category_skeletons(): void
    {
        $admin = Admin::factory()->operator()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('商品與 SKU', false);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('分類管理', false);
    }
}
