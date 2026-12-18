<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CategorySeeder extends Seeder
{
    /**
     * Demo categories for local / staging smoke tests.
     */
    public function run(): void
    {
        $roots = [
            [
                'slug' => 'earrings',
                'sort_order' => 1,
                'image' => 'earrings.png',
                'translations' => [
                    'zh-TW' => ['name' => '耳環', 'description' => '貓耳／毛球耳飾'],
                    'zh-CN' => ['name' => '耳环', 'description' => '猫耳／毛球耳饰'],
                ],
            ],
            [
                'slug' => 'necklaces',
                'sort_order' => 2,
                'image' => 'necklaces.png',
                'translations' => [
                    'zh-TW' => ['name' => '項鍊', 'description' => '鈴鐺與鎖骨鏈'],
                    'zh-CN' => ['name' => '项链', 'description' => '铃铛与锁骨链'],
                ],
            ],
            [
                'slug' => 'hair-accessories',
                'sort_order' => 3,
                'image' => 'hair-accessories.png',
                'translations' => [
                    'zh-TW' => ['name' => '髮飾', 'description' => '爪印夾與髮圈'],
                    'zh-CN' => ['name' => '发饰', 'description' => '爪印夹与发圈'],
                ],
            ],
        ];

        foreach ($roots as $root) {
            $category = Category::query()->updateOrCreate(
                ['slug' => $root['slug']],
                [
                    'parent_id' => null,
                    'is_active' => true,
                    'sort_order' => $root['sort_order'],
                    'image_path' => $this->demoImagePath($root['image']),
                ],
            );

            foreach ($root['translations'] as $locale => $translation) {
                $category->translations()->updateOrCreate(
                    ['locale' => $locale],
                    $translation,
                );
            }
        }

        $earrings = Category::query()->where('slug', 'earrings')->firstOrFail();

        $child = Category::query()->updateOrCreate(
            ['slug' => 'cat-ear-clips'],
            [
                'parent_id' => $earrings->id,
                'is_active' => true,
                'sort_order' => 1,
                'image_path' => $this->demoImagePath('cat-ear-clips.png'),
            ],
        );

        $child->translations()->updateOrCreate(
            ['locale' => 'zh-TW'],
            ['name' => '貓耳夾', 'description' => '示範子分類（繁中）'],
        );
        $child->translations()->updateOrCreate(
            ['locale' => 'zh-CN'],
            ['name' => '猫耳夹', 'description' => '示范子分类（简中）'],
        );
    }

    /**
     * Tiny valid PNG written to the public disk for demo / smoke tests.
     */
    private function demoImagePath(string $filename): string
    {
        $relative = Category::IMAGE_DIRECTORY.'/'.$filename;
        $disk = Storage::disk(Category::IMAGE_DISK);

        if (! $disk->exists($relative)) {
            // 1×1 PNG
            $disk->put(
                $relative,
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==', true),
            );
        }

        return $relative;
    }
}
