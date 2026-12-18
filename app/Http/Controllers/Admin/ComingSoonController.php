<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComingSoonController extends Controller
{
    /**
     * @var array<string, array{title: string, description: string}>
     */
    private array $modules = [
        'admin.orders.index' => [
            'title' => '訂單對帳與出貨',
            'description' => '待對帳、確認收款、退回重填、出貨與取消將於階段三實作。',
        ],
        'admin.shipping-zones.index' => [
            'title' => '配送區域與運費',
            'description' => '四區分區運費與 auto_complete_days 設定頁即將補上。',
        ],
        'admin.currencies.index' => [
            'title' => '幣別與匯率',
            'description' => 'TWD／CNY 匯率維護介面即將補上（資料表與 Seeder 已就緒）。',
        ],
        'admin.payment-accounts.index' => [
            'title' => '線下收款帳戶',
            'description' => '依幣別維護銀行帳號與收款 QR Code 的 CRUD 即將補上。',
        ],
        'admin.settings.index' => [
            'title' => '系統參數',
            'description' => '付款期限、退回順延時數與憑證必填設定即將補上。',
        ],
        'admin.admins.index' => [
            'title' => '管理者帳號',
            'description' => '超級管理者可新增／停用 operator 帳號的介面即將補上。',
        ],
    ];

    public function __invoke(Request $request): View
    {
        $routeName = $request->route()?->getName();

        abort_unless(is_string($routeName) && array_key_exists($routeName, $this->modules), 404);

        return view('admin.coming-soon', $this->modules[$routeName]);
    }
}
