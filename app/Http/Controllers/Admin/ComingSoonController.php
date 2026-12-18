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
            'title' => 'admin.modules.orders.title',
            'description' => 'admin.modules.orders.description',
        ],
        'admin.shipping-zones.index' => [
            'title' => 'admin.modules.shipping_zones.title',
            'description' => 'admin.modules.shipping_zones.description',
        ],
        'admin.currencies.index' => [
            'title' => 'admin.modules.currencies.title',
            'description' => 'admin.modules.currencies.description',
        ],
        'admin.payment-accounts.index' => [
            'title' => 'admin.modules.payment_accounts.title',
            'description' => 'admin.modules.payment_accounts.description',
        ],
        'admin.settings.index' => [
            'title' => 'admin.modules.settings.title',
            'description' => 'admin.modules.settings.description',
        ],
        'admin.admins.index' => [
            'title' => 'admin.modules.admins.title',
            'description' => 'admin.modules.admins.description',
        ],
    ];

    public function __invoke(Request $request): View
    {
        $routeName = $request->route()?->getName();

        abort_unless(is_string($routeName) && array_key_exists($routeName, $this->modules), 404);

        $module = $this->modules[$routeName];

        return view('admin.coming-soon', [
            'title' => __($module['title']),
            'description' => __($module['description']),
        ]);
    }
}
