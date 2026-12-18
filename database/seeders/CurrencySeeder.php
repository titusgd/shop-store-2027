<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currencies = [
            [
                'code' => 'TWD',
                'name' => '新台幣',
                'symbol' => 'NT$',
                'rate_from_twd' => '1.000000',
                'decimal_places' => 0,
                'is_base' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'CNY',
                'name' => '人民幣',
                'symbol' => '¥',
                'rate_from_twd' => '0.225000',
                'decimal_places' => 2,
                'is_base' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($currencies as $currency) {
            Currency::query()->updateOrCreate(
                ['code' => $currency['code']],
                $currency,
            );
        }
    }
}
