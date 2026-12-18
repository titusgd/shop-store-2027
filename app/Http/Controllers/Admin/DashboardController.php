<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                [
                    'label' => '待對帳訂單',
                    'value' => '—',
                    'hint' => '訂單模組上線後顯示',
                    'tone' => 'warning',
                ],
                [
                    'label' => '待出貨訂單',
                    'value' => '—',
                    'hint' => '訂單模組上線後顯示',
                    'tone' => 'accent',
                ],
                [
                    'label' => '低庫存 SKU',
                    'value' => '—',
                    'hint' => '商品庫存模組上線後顯示',
                    'tone' => 'danger',
                ],
                [
                    'label' => '本月已收款（TWD）',
                    'value' => '—',
                    'hint' => '以 grand_total_twd 彙總',
                    'tone' => 'success',
                ],
            ],
        ]);
    }
}
