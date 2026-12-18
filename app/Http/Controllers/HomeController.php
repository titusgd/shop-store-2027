<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\LocaleService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Soft tone cycle for category cards without images (dev / pre-#9).
     *
     * @var list<string>
     */
    private const CATEGORY_TONES = [
        'bg-[#ead5d8]',
        'bg-[#e4d8d1]',
        'bg-[#e8d9c8]',
        'bg-[#e6d4d9]',
    ];

    public function __invoke(LocaleService $locales): View
    {
        $locale = $locales->resolveFromRequest(request());

        return view('home', [
            'categories' => $this->activeRootCategories(),
            'categoryLocale' => $locale,
            'categoryTones' => self::CATEGORY_TONES,
        ]);
    }

    /**
     * Active root categories for the storefront（子分類不進首頁精選區塊）.
     *
     * @return Collection<int, Category>
     */
    private function activeRootCategories(): Collection
    {
        if (! Schema::hasTable('categories')) {
            return collect();
        }

        return Category::query()
            ->roots()
            ->active()
            ->with('translations')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
}
