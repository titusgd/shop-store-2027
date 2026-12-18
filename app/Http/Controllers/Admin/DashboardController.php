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
                    'label' => __('admin.dashboard.stats.pending_payment'),
                    'value' => '—',
                    'hint' => __('admin.dashboard.hints.orders_later'),
                    'tone' => 'warning',
                ],
                [
                    'label' => __('admin.dashboard.stats.pending_shipment'),
                    'value' => '—',
                    'hint' => __('admin.dashboard.hints.orders_later'),
                    'tone' => 'accent',
                ],
                [
                    'label' => __('admin.dashboard.stats.low_stock'),
                    'value' => '—',
                    'hint' => __('admin.dashboard.hints.inventory_later'),
                    'tone' => 'danger',
                ],
                [
                    'label' => __('admin.dashboard.stats.month_revenue'),
                    'value' => '—',
                    'hint' => __('admin.dashboard.hints.revenue_agg'),
                    'tone' => 'success',
                ],
            ],
        ]);
    }
}
