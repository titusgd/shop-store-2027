<?php

namespace Database\Seeders;

use App\Models\ShippingZone;
use Illuminate\Database\Seeder;

class ShippingZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zones = [
            [
                'code' => 'TW_MAIN',
                'country_code' => 'TW',
                'fee_twd' => '100.00',
                'auto_complete_days' => 7,
                'is_active' => true,
                'sort_order' => 1,
                'translations' => [
                    'zh-TW' => ['name' => '台灣本島宅配', 'description' => '台灣本島一般宅配'],
                    'zh-CN' => ['name' => '台湾本岛宅配', 'description' => '台湾本岛一般宅配'],
                ],
            ],
            [
                'code' => 'TW_ISLAND',
                'country_code' => 'TW',
                'fee_twd' => '220.00',
                'auto_complete_days' => 7,
                'is_active' => true,
                'sort_order' => 2,
                'translations' => [
                    'zh-TW' => ['name' => '台灣離島宅配', 'description' => '澎湖、金門、馬祖等離島'],
                    'zh-CN' => ['name' => '台湾离岛宅配', 'description' => '澎湖、金门、马祖等离岛'],
                ],
            ],
            [
                'code' => 'CN_MAINLAND',
                'country_code' => 'CN',
                'fee_twd' => '350.00',
                'auto_complete_days' => 14,
                'is_active' => true,
                'sort_order' => 3,
                'translations' => [
                    'zh-TW' => ['name' => '中國大陸跨境配送', 'description' => '需實名清關，買家自行負擔關稅'],
                    'zh-CN' => ['name' => '中国大陆跨境配送', 'description' => '需实名清关，买家自行负担关税'],
                ],
            ],
            [
                'code' => 'OVERSEAS_OTHER',
                'country_code' => '**',
                'fee_twd' => '600.00',
                'auto_complete_days' => 14,
                'is_active' => false,
                'sort_order' => 4,
                'translations' => [
                    'zh-TW' => ['name' => '其他海外地區', 'description' => '預設停用，待營運確認後啟用'],
                    'zh-CN' => ['name' => '其他海外地区', 'description' => '默认停用，待运营确认后启用'],
                ],
            ],
        ];

        foreach ($zones as $zoneData) {
            $translations = $zoneData['translations'];
            unset($zoneData['translations']);

            $zone = ShippingZone::query()->updateOrCreate(
                ['code' => $zoneData['code']],
                [
                    ...$zoneData,
                    'free_shipping_threshold_twd' => null,
                ],
            );

            foreach ($translations as $locale => $translation) {
                $zone->translations()->updateOrCreate(
                    ['locale' => $locale],
                    $translation,
                );
            }
        }
    }
}
