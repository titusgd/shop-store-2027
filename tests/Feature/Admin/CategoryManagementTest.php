<?php

namespace Tests\Feature\Admin;

use App\Enums\AdminRole;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_can_create_parent_and_child_categories(): void
    {
        $operator = Admin::factory()->operator()->create();

        $this->actingAs($operator, 'admin')
            ->post(route('admin.categories.store'), [
                'slug' => 'cat-charms',
                'sort_order' => 10,
                'is_active' => '1',
                'translations' => [
                    'zh-TW' => ['name' => '貓系吊飾', 'description' => '可愛吊飾'],
                    'zh-CN' => ['name' => '猫系吊饰', 'description' => null],
                ],
            ])
            ->assertRedirect(route('admin.categories.index'));

        $parent = Category::query()->where('slug', 'cat-charms')->first();
        $this->assertNotNull($parent);
        $this->assertSame('貓系吊飾', $parent->translatedName());
        $this->assertSame('猫系吊饰', $parent->translation('zh-CN')?->name);

        $this->actingAs($operator, 'admin')
            ->post(route('admin.categories.store'), [
                'parent_id' => $parent->id,
                'slug' => 'mini-charms',
                'sort_order' => 1,
                'is_active' => '1',
                'translations' => [
                    'zh-TW' => ['name' => '迷你吊飾', 'description' => null],
                ],
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'slug' => 'mini-charms',
            'parent_id' => $parent->id,
        ]);
    }

    public function test_cannot_nest_deeper_than_two_levels(): void
    {
        $admin = Admin::factory()->superAdmin()->create();
        $parent = Category::factory()->create();
        $child = Category::factory()->childOf($parent)->create();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.categories.store'), [
                'parent_id' => $child->id,
                'sort_order' => 1,
                'is_active' => '1',
                'translations' => [
                    'zh-TW' => ['name' => '第三層', 'description' => null],
                ],
            ])
            ->assertSessionHasErrors('parent_id');
    }

    public function test_can_update_sort_order_and_toggle_active(): void
    {
        $admin = Admin::factory()->operator()->create();
        $category = Category::factory()->create([
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.categories.update', $category), [
                'slug' => $category->slug,
                'sort_order' => 20,
                'is_active' => '0',
                'translations' => [
                    'zh-TW' => ['name' => '更新後名稱', 'description' => null],
                ],
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertSame(20, $category->sort_order);
        $this->assertFalse($category->is_active);
        $this->assertSame('更新後名稱', $category->translatedName());

        $this->actingAs($admin, 'admin')
            ->post(route('admin.categories.toggle-active', $category))
            ->assertRedirect();

        $this->assertTrue($category->fresh()->is_active);
    }

    public function test_cannot_delete_category_with_products(): void
    {
        $admin = Admin::factory()->operator()->create();
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_cannot_delete_category_with_children(): void
    {
        $admin = Admin::factory()->operator()->create();
        $parent = Category::factory()->create();
        Category::factory()->childOf($parent)->create();

        $this->actingAs($admin, 'admin')
            ->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $parent))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $parent->id]);
    }

    public function test_can_delete_empty_category(): void
    {
        $admin = Admin::factory()->operator()->create();
        $category = Category::factory()->create([
            'slug' => 'to-delete',
        ]);

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_guest_cannot_access_category_admin(): void
    {
        $this->get(route('admin.categories.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_index_lists_categories_for_authenticated_admin(): void
    {
        $admin = Admin::factory()->create(['role' => AdminRole::Operator]);
        $category = Category::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee($category->translatedName(), false)
            ->assertSee('新增分類', false);
    }
}
