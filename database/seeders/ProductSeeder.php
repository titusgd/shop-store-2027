<?php

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Services\InventoryService;
use App\Services\ProductCatalogService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /**
     * Demo products: one single-SKU + one multi-variant.
     */
    public function run(): void
    {
        $category = Category::query()->where('slug', 'earrings')->first()
            ?? Category::query()->roots()->orderBy('id')->first();

        if ($category === null) {
            $this->command?->warn('ProductSeeder skipped: no categories. Run CategorySeeder first.');

            return;
        }

        $admin = Admin::query()->first();
        $catalog = app(ProductCatalogService::class);
        $inventory = app(InventoryService::class);

        $single = Product::query()->updateOrCreate(
            ['slug' => 'soft-paw-ear-clip'],
            [
                'category_id' => $category->id,
                'base_price_twd' => 320,
                'status' => ProductStatus::Active,
                'sort_order' => 1,
            ],
        );

        $catalog->syncTranslations($single, [
            'zh-TW' => [
                'name' => '軟萌貓爪耳夾',
                'short_description' => '日常可愛小耳夾',
                'description' => '示範單規格商品，對應一筆預設 SKU。',
            ],
            'zh-CN' => [
                'name' => '软萌猫爪耳夹',
                'short_description' => '日常可爱小耳夹',
                'description' => '示范单规格商品，对应一笔默认 SKU。',
            ],
        ]);

        if ($single->images()->doesntExist()) {
            $path = $this->demoImage('soft-paw-ear-clip.png');
            $single->images()->create([
                'path' => $path,
                'is_primary' => true,
                'sort_order' => 1,
            ]);
        }

        $sku = $single->skus()->updateOrCreate(
            ['sku_code' => 'EAR-PAW-001'],
            [
                'price_twd' => 320,
                'stock_qty' => 25,
                'is_active' => true,
            ],
        );

        if ($sku->inventoryLogs()->doesntExist()) {
            $inventory->recordInitialStock($sku->fresh(), $admin, 'Seeder 初始庫存');
        }

        $single->update(['base_price_twd' => 320]);

        $variant = Product::query()->updateOrCreate(
            ['slug' => 'bell-necklace'],
            [
                'category_id' => Category::query()->where('slug', 'necklaces')->value('id') ?? $category->id,
                'base_price_twd' => 390,
                'status' => ProductStatus::Active,
                'sort_order' => 2,
            ],
        );

        $catalog->syncTranslations($variant, [
            'zh-TW' => [
                'name' => '迷你鈴鐺項鍊',
                'short_description' => '雙色可選',
                'description' => '示範多規格商品（顏色）。',
            ],
            'zh-CN' => [
                'name' => '迷你铃铛项链',
                'short_description' => '双色可选',
                'description' => '示范多规格商品（颜色）。',
            ],
        ]);

        if ($variant->images()->doesntExist()) {
            $variant->images()->create([
                'path' => $this->demoImage('bell-necklace.png'),
                'is_primary' => true,
                'sort_order' => 1,
            ]);
        }

        if ($variant->skus()->doesntExist()) {
            $catalog->syncVariantSkus(
                $variant,
                [
                    [
                        'name' => ['zh-TW' => '顏色', 'zh-CN' => '颜色'],
                        'values' => [
                            ['zh-TW' => '金色', 'zh-CN' => '金色'],
                            ['zh-TW' => '銀色', 'zh-CN' => '银色'],
                        ],
                    ],
                ],
                [
                    [
                        'sku_code' => 'NEC-BELL-GOLD',
                        'price_twd' => 390,
                        'stock_qty' => 12,
                        'is_active' => true,
                        'value_indexes' => [0 => 0],
                    ],
                    [
                        'sku_code' => 'NEC-BELL-SILVER',
                        'price_twd' => 410,
                        'stock_qty' => 8,
                        'is_active' => true,
                        'value_indexes' => [0 => 1],
                    ],
                ],
                $admin,
                true,
            );
        }
    }

    private function demoImage(string $filename): string
    {
        $relative = Product::IMAGE_DIRECTORY.'/'.$filename;
        $disk = Storage::disk(Product::IMAGE_DISK);

        if (! $disk->exists($relative)) {
            $disk->put(
                $relative,
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==', true),
            );
        }

        return $relative;
    }
}
