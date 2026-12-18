<?php

namespace Database\Seeders;

use App\Models\Locale;
use Illuminate\Database\Seeder;

class LocaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locales = [
            [
                'code' => 'zh-TW',
                'laravel_locale' => 'zh_TW',
                'name' => '繁體中文',
                'native_name' => '繁體中文',
                'short_label' => '繁中',
                'is_default' => true,
                'is_active' => true,
                'is_content_required' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'zh-CN',
                'laravel_locale' => 'zh_CN',
                'name' => '簡體中文',
                'native_name' => '简体中文',
                'short_label' => '简中',
                'is_default' => false,
                'is_active' => true,
                'is_content_required' => false,
                'sort_order' => 2,
            ],
        ];

        foreach ($locales as $locale) {
            Locale::query()->updateOrCreate(
                ['code' => $locale['code']],
                $locale,
            );
        }
    }
}
