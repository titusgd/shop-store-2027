<?php

namespace Tests\Feature\Admin;

use App\Enums\AdminRole;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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

    public function test_operator_can_upload_category_image_on_create(): void
    {
        Storage::fake(Category::IMAGE_DISK);

        $operator = Admin::factory()->operator()->create();
        $image = UploadedFile::fake()->image('earrings.png', 320, 240);

        $this->actingAs($operator, 'admin')
            ->post(route('admin.categories.store'), [
                'slug' => 'with-image',
                'sort_order' => 3,
                'is_active' => '1',
                'image' => $image,
                'translations' => [
                    'zh-TW' => ['name' => '有圖分類', 'description' => null],
                ],
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('slug', 'with-image')->first();

        $this->assertNotNull($category);
        $this->assertNotNull($category->image_path);
        Storage::disk(Category::IMAGE_DISK)->assertExists($category->image_path);

        $this->actingAs($operator, 'admin')
            ->get(route('admin.categories.edit', $category))
            ->assertOk()
            ->assertSee('分類圖片', false)
            ->assertSee($category->imageUrl(), false);
    }

    public function test_operator_can_replace_and_clear_category_image(): void
    {
        Storage::fake(Category::IMAGE_DISK);

        $operator = Admin::factory()->operator()->create();
        $original = UploadedFile::fake()->image('original.png')->store(Category::IMAGE_DIRECTORY, Category::IMAGE_DISK);

        $category = Category::factory()->create([
            'image_path' => $original,
        ]);

        $replacement = UploadedFile::fake()->image('replacement.jpg', 200, 200);

        $this->actingAs($operator, 'admin')
            ->put(route('admin.categories.update', $category), [
                'slug' => $category->slug,
                'sort_order' => $category->sort_order,
                'is_active' => '1',
                'image' => $replacement,
                'translations' => [
                    'zh-TW' => ['name' => '替換圖片', 'description' => null],
                ],
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertNotSame($original, $category->image_path);
        Storage::disk(Category::IMAGE_DISK)->assertMissing($original);
        Storage::disk(Category::IMAGE_DISK)->assertExists($category->image_path);

        $currentPath = $category->image_path;

        $this->actingAs($operator, 'admin')
            ->put(route('admin.categories.update', $category), [
                'slug' => $category->slug,
                'sort_order' => $category->sort_order,
                'is_active' => '1',
                'remove_image' => '1',
                'translations' => [
                    'zh-TW' => ['name' => '清除圖片', 'description' => null],
                ],
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertNull($category->image_path);
        Storage::disk(Category::IMAGE_DISK)->assertMissing($currentPath);
    }

    public function test_rejects_non_image_upload(): void
    {
        Storage::fake(Category::IMAGE_DISK);

        $admin = Admin::factory()->operator()->create();
        $file = UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.categories.store'), [
                'slug' => 'bad-image',
                'sort_order' => 1,
                'is_active' => '1',
                'image' => $file,
                'translations' => [
                    'zh-TW' => ['name' => '壞圖', 'description' => null],
                ],
            ])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('categories', ['slug' => 'bad-image']);
    }

    public function test_category_seeder_writes_demo_images(): void
    {
        Storage::fake(Category::IMAGE_DISK);

        $this->seed(CategorySeeder::class);

        $earrings = Category::query()->where('slug', 'earrings')->first();

        $this->assertNotNull($earrings);
        $this->assertNotNull($earrings->image_path);
        Storage::disk(Category::IMAGE_DISK)->assertExists($earrings->image_path);
        $this->assertNotNull($earrings->imageUrl());
    }
}
