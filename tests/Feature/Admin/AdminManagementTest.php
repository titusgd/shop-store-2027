<?php

namespace Tests\Feature\Admin;

use App\Enums\AdminRole;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_cannot_access_admin_management(): void
    {
        $operator = Admin::factory()->operator()->create();

        $this->actingAs($operator, 'admin')
            ->get(route('admin.admins.index'))
            ->assertForbidden();

        $this->actingAs($operator, 'admin')
            ->post(route('admin.admins.store'), [
                'name' => '新管理者',
                'email' => 'new@miaozhua.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => AdminRole::Operator->value,
                'is_active' => '1',
            ])
            ->assertForbidden();
    }

    public function test_super_admin_can_list_and_create_admins(): void
    {
        $superAdmin = Admin::factory()->superAdmin()->create();

        $this->actingAs($superAdmin, 'admin')
            ->get(route('admin.admins.index'))
            ->assertOk()
            ->assertSee('管理者帳號', false)
            ->assertSee($superAdmin->email, false);

        $this->actingAs($superAdmin, 'admin')
            ->post(route('admin.admins.store'), [
                'name' => '營運小喵',
                'email' => 'operator@miaozhua.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => AdminRole::Operator->value,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.admins.index'));

        $this->assertDatabaseHas('admins', [
            'email' => 'operator@miaozhua.test',
            'role' => AdminRole::Operator->value,
            'is_active' => 1,
        ]);

        $this->actingAs($superAdmin, 'admin')
            ->followingRedirects()
            ->post(route('admin.admins.store'), [
                'name' => '另一位營運',
                'email' => 'operator2@miaozhua.test',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => AdminRole::Operator->value,
                'is_active' => '1',
            ])
            ->assertOk()
            ->assertSee('已新增管理者帳號。', false)
            ->assertSee('data-flash-toast', false)
            ->assertSee('data-duration="5000"', false)
            ->assertSee('aria-label="關閉提示"', false);
    }

    public function test_super_admin_can_update_role_and_password(): void
    {
        $superAdmin = Admin::factory()->superAdmin()->create();
        $target = Admin::factory()->operator()->create([
            'email' => 'staff@miaozhua.test',
        ]);

        $this->actingAs($superAdmin, 'admin')
            ->put(route('admin.admins.update', $target), [
                'name' => '升級營運',
                'email' => 'staff@miaozhua.test',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
                'role' => AdminRole::SuperAdmin->value,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.admins.index'));

        $target->refresh();

        $this->assertSame('升級營運', $target->name);
        $this->assertSame(AdminRole::SuperAdmin, $target->role);
        $this->assertTrue(password_verify('new-password-123', $target->password));
    }

    public function test_super_admin_can_deactivate_operator(): void
    {
        $superAdmin = Admin::factory()->superAdmin()->create();
        $operator = Admin::factory()->operator()->create();

        $this->actingAs($superAdmin, 'admin')
            ->post(route('admin.admins.toggle-active', $operator))
            ->assertRedirect();

        $this->assertFalse($operator->fresh()->is_active);
    }

    public function test_cannot_deactivate_own_account(): void
    {
        $superAdmin = Admin::factory()->superAdmin()->create();

        $this->actingAs($superAdmin, 'admin')
            ->from(route('admin.admins.index'))
            ->post(route('admin.admins.toggle-active', $superAdmin))
            ->assertRedirect(route('admin.admins.index'))
            ->assertSessionHasErrors('admin');

        $this->assertTrue($superAdmin->fresh()->is_active);
    }

    public function test_cannot_deactivate_last_active_super_admin(): void
    {
        $onlySuperAdmin = Admin::factory()->superAdmin()->create();
        $anotherSuperAdmin = Admin::factory()->superAdmin()->create();

        $this->actingAs($anotherSuperAdmin, 'admin')
            ->post(route('admin.admins.toggle-active', $onlySuperAdmin))
            ->assertRedirect();

        $this->assertFalse($onlySuperAdmin->fresh()->is_active);

        $this->actingAs($anotherSuperAdmin, 'admin')
            ->from(route('admin.admins.edit', $anotherSuperAdmin))
            ->put(route('admin.admins.update', $anotherSuperAdmin), [
                'name' => $anotherSuperAdmin->name,
                'email' => $anotherSuperAdmin->email,
                'role' => AdminRole::Operator->value,
                'is_active' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('role');

        $this->assertSame(AdminRole::SuperAdmin, $anotherSuperAdmin->fresh()->role);
    }

    public function test_admin_list_can_search_by_email(): void
    {
        $superAdmin = Admin::factory()->superAdmin()->create([
            'email' => 'boss@miaozhua.test',
        ]);
        Admin::factory()->operator()->create([
            'name' => '小幫手',
            'email' => 'helper@miaozhua.test',
        ]);

        $this->actingAs($superAdmin, 'admin')
            ->get(route('admin.admins.index', ['q' => 'helper@']))
            ->assertOk()
            ->assertSee('helper@miaozhua.test', false)
            ->assertDontSee('boss@miaozhua.test', false);
    }

    public function test_deactivated_admin_cannot_remain_authenticated(): void
    {
        $superAdmin = Admin::factory()->superAdmin()->create();
        $operator = Admin::factory()->operator()->create();

        $this->actingAs($operator, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk();

        $operator->update(['is_active' => false]);

        $this->actingAs($operator, 'admin')
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }
}
