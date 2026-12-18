<?php

namespace Database\Seeders;

use App\Models\OfflinePaymentAccount;
use Illuminate\Database\Seeder;

class OfflinePaymentAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'currency_code' => 'TWD',
                'title' => '喵爪台幣匯款帳戶（示範）',
                'bank_code' => '822',
                'bank_name' => '中國信託商業銀行',
                'account_name' => '喵爪商行',
                'account_number' => '123456789012',
                'instructions_zh_tw' => '請於付款期限內完成匯款，並於訂單頁回報匯款資訊。',
                'instructions_zh_cn' => '请于付款期限内完成汇款，并于订单页回报汇款信息。',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'currency_code' => 'CNY',
                'title' => '喵爪人民幣收款帳戶（示範）',
                'bank_code' => null,
                'bank_name' => null,
                'account_name' => '喵爪商行',
                'account_number' => null,
                'instructions_zh_tw' => '請使用支付寶／微信掃描收款碼完成付款後回報。',
                'instructions_zh_cn' => '请使用支付宝／微信扫描收款码完成付款后回报。',
                'is_active' => true,
                'sort_order' => 1,
            ],
        ];

        foreach ($accounts as $account) {
            OfflinePaymentAccount::query()->updateOrCreate(
                [
                    'currency_code' => $account['currency_code'],
                    'title' => $account['title'],
                ],
                $account,
            );
        }
    }
}
