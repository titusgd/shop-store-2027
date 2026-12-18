<?php

namespace Tests\Feature\Admin;

use App\Enums\InventoryLogType;
use App\Enums\ProductStatus;
use App\Models\Admin;
use App\Models\Category;
use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\ProductSku;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_can_create_single_sku_product_with_image(): void
    {
        Storage::fake('public');

        $operator = Admin::factory()->operator()->create();
        $category = Category::factory()->create();

        $this->actingAs($operator, 'admin')
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'slug' => 'demo-clip',
                'status' => ProductStatus::Active->value,
                'sort_order' => 1,
                'translations' => [
                    'zh-TW' => [
                        'name' => '示範耳夾',
                        'short_description' => '簡述',
                        'description' => '詳細',
                    ],
                    'zh-CN' => [
                        'name' => '示范耳夹',
                    ],
                ],
                'images' => [UploadedFile::fake()->image('main.png', 400, 500)],
                'sku' => [
                    'sku_code' => 'DEMO-CLIP-01',
                    'price_twd' => 280,
                    'stock_qty' => 10,
                    'is_active' => '1',
                ],
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'demo-clip')->first();
        $this->assertNotNull($product);
        $this->assertSame('示範耳夾', $product->translatedName());
        $this->assertSame(1, $product->skus()->count());
        $this->assertSame(1, $product->images()->count());
        Storage::disk('public')->assertExists($product->images()->first()->path);

        $sku = $product->skus()->first();
        $this->assertSame('DEMO-CLIP-01', $sku->sku_code);
        $this->assertSame(10, $sku->stock_qty);
        $this->assertDatabaseHas('inventory_logs', [
            'product_sku_id' => $sku->id,
            'type' => InventoryLogType::ManualAdjust->value,
            'after_qty' => 10,
        ]);
    }

    public function test_operator_can_create_multi_variant_product(): void
    {
        $operator = Admin::factory()->operator()->create();
        $category = Category::factory()->create();

        $this->actingAs($operator, 'admin')
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'status' => ProductStatus::Active->value,
                'sort_order' => 2,
                'has_variants' => '1',
                'translations' => [
                    'zh-TW' => ['name' => '雙色項鍊'],
                ],
                'options' => [
                    [
                        'name' => ['zh-TW' => '顏色', 'zh-CN' => '颜色'],
                        'values' => [
                            ['zh-TW' => '金色', 'zh-CN' => '金色'],
                            ['zh-TW' => '銀色', 'zh-CN' => '银色'],
                        ],
                    ],
                ],
                'skus' => [
                    [
                        'sku_code' => 'NECK-GOLD',
                        'price_twd' => 390,
                        'stock_qty' => 5,
                        'is_active' => '1',
                        'value_indexes' => [0 => 0],
                    ],
                    [
                        'sku_code' => 'NECK-SILVER',
                        'price_twd' => 410,
                        'stock_qty' => 3,
                        'is_active' => '1',
                        'value_indexes' => [0 => 1],
                    ],
                ],
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::query()->whereHas('translations', fn ($q) => $q->where('name', '雙色項鍊'))->first();
        $this->assertNotNull($product);
        $this->assertCount(1, $product->options);
        $this->assertCount(2, $product->skus);
        $this->assertSame('390.00', (string) $product->fresh()->base_price_twd);
        $this->assertTrue($product->skus->first()->optionValues->isNotEmpty());
    }

    public function test_manual_stock_adjust_requires_note_and_writes_log(): void
    {
        $admin = Admin::factory()->operator()->create();
        $product = Product::factory()->active()->create();
        $sku = ProductSku::factory()->create([
            'product_id' => $product->id,
            'stock_qty' => 10,
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.skus.adjust-stock', [$product, $sku]), [
                'change_qty' => 5,
            ])
            ->assertSessionHasErrors('note');

        $this->actingAs($admin, 'admin')
            ->from(route('admin.products.edit', $product))
            ->post(route('admin.products.skus.adjust-stock', [$product, $sku]), [
                'change_qty' => -3,
                'note' => '盤點修正',
            ])
            ->assertRedirect(route('admin.products.edit', $product));

        $sku->refresh();
        $this->assertSame(7, $sku->stock_qty);

        $log = InventoryLog::query()->where('product_sku_id', $sku->id)->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame(InventoryLogType::ManualAdjust, $log->type);
        $this->assertSame(-3, $log->change_qty);
        $this->assertSame(10, $log->before_qty);
        $this->assertSame(7, $log->after_qty);
        $this->assertSame('盤點修正', $log->note);
        $this->assertSame($admin->id, $log->operator_id);
    }

    public function test_toggle_status_and_reject_invalid_image(): void
    {
        Storage::fake('public');

        $admin = Admin::factory()->operator()->create();
        $product = Product::factory()->active()->create();
        ProductSku::factory()->create(['product_id' => $product->id]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.toggle-status', $product))
            ->assertRedirect();

        $this->assertSame(ProductStatus::Archived, $product->fresh()->status);

        $category = Category::factory()->create();

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'status' => ProductStatus::Draft->value,
                'sort_order' => 1,
                'translations' => ['zh-TW' => ['name' => '壞圖商品']],
                'images' => [UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf')],
                'sku' => [
                    'sku_code' => 'BAD-IMG-01',
                    'price_twd' => 100,
                    'stock_qty' => 1,
                ],
            ])
            ->assertSessionHasErrors('images.0');
    }

    public function test_product_seeder_creates_demo_catalog(): void
    {
        Storage::fake('public');

        $this->seed([CategorySeeder::class, ProductSeeder::class]);

        $this->assertDatabaseHas('products', ['slug' => 'soft-paw-ear-clip']);
        $this->assertDatabaseHas('product_skus', ['sku_code' => 'EAR-PAW-001']);
        $this->assertDatabaseHas('product_skus', ['sku_code' => 'NEC-BELL-GOLD']);

        $this->actingAs(Admin::factory()->operator()->create(), 'admin')
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('軟萌貓爪耳夾', false)
            ->assertSee('迷你鈴鐺項鍊', false);
    }

    public function test_guest_cannot_access_product_admin(): void
    {
        $this->get(route('admin.products.index'))
            ->assertRedirect(route('admin.login'));
    }
}
