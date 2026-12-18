<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdjustProductStockRequest;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSku;
use App\Services\InventoryService;
use App\Services\ProductCatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use InvalidArgumentException;

class ProductController extends Controller
{
    public function __construct(
        private ProductCatalogService $catalog,
        private InventoryService $inventory,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $status = $request->string('status')->toString();

        $products = Product::query()
            ->with(['translations', 'category.translations', 'images', 'skus'])
            ->withCount('skus')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('slug', 'like', "%{$search}%")
                        ->orWhereHas('translations', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('skus', fn ($q) => $q->where('sku_code', 'like', "%{$search}%"));
                });
            })
            ->when(
                $status !== '' && ProductStatus::tryFrom($status),
                fn ($query) => $query->where('status', $status),
            )
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'search' => $search,
            'status' => $status,
            'statuses' => ProductStatus::cases(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $admin = $request->user('admin');
        $hasVariants = $request->boolean('has_variants') && filled($request->input('skus'));

        $product = DB::transaction(function () use ($request, $admin, $hasVariants): Product {
            $product = Product::query()->create([
                'category_id' => $request->validated('category_id'),
                'slug' => $this->catalog->resolveSlug(
                    $request->validated('slug'),
                    $request->input('translations.zh-TW.name'),
                ),
                'base_price_twd' => 0,
                'status' => $request->validated('status'),
                'sort_order' => $request->integer('sort_order'),
            ]);

            $this->catalog->syncTranslations($product, $request->input('translations', []));

            if ($request->hasFile('images')) {
                $this->catalog->storeImages($product, $request->file('images', []));
            }

            if ($hasVariants) {
                $this->catalog->syncVariantSkus(
                    $product,
                    $request->input('options', []),
                    $request->input('skus', []),
                    $admin,
                    true,
                );
            } else {
                $this->catalog->syncSingleSku($product, $request->input('sku', []), $admin, true);
            }

            return $product->fresh(['translations']);
        });

        return redirect()
            ->route('admin.products.index')
            ->with('status', "已新增商品「{$product->translatedName()}」。");
    }

    public function edit(Product $product): View
    {
        $product->load([
            'translations',
            'images',
            'options.translations',
            'options.values.translations',
            'skus.optionValues',
            'skus.inventoryLogs' => fn ($q) => $q->latest('created_at')->limit(20),
        ]);

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $this->categoryOptions(),
            'inventoryLogs' => $product->skus
                ->flatMap(fn (ProductSku $sku) => $sku->inventoryLogs->map(
                    fn ($log) => $log->setRelation('sku', $sku),
                ))
                ->sortByDesc('created_at')
                ->take(30)
                ->values(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $admin = $request->user('admin');
        $hasVariants = $request->boolean('has_variants') && filled($request->input('skus'));

        DB::transaction(function () use ($request, $product, $admin, $hasVariants): void {
            $product->update([
                'category_id' => $request->validated('category_id'),
                'slug' => $this->catalog->resolveSlug(
                    $request->validated('slug'),
                    $request->input('translations.zh-TW.name'),
                    $product,
                ),
                'status' => $request->validated('status'),
                'sort_order' => $request->integer('sort_order'),
            ]);

            $this->catalog->syncTranslations($product, $request->input('translations', []));

            if ($request->filled('remove_image_ids')) {
                $this->catalog->removeImages($product, $request->input('remove_image_ids', []));
            }

            if ($request->hasFile('images')) {
                $this->catalog->storeImages($product, $request->file('images', []));
            }

            $this->catalog->setPrimaryImage(
                $product,
                $request->filled('primary_image_id') ? (int) $request->input('primary_image_id') : null,
            );

            if ($hasVariants) {
                $this->catalog->syncVariantSkus(
                    $product->fresh(),
                    $request->input('options', []),
                    $request->input('skus', []),
                    $admin,
                    false,
                );
            } else {
                $this->catalog->syncSingleSku($product->fresh(), $request->input('sku', []), $admin, false);
            }
        });

        $product->refresh()->load('translations');

        return redirect()
            ->route('admin.products.index')
            ->with('status', "已更新商品「{$product->translatedName()}」。");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->loadMissing('translations', 'images', 'skus')->translatedName();
        $this->catalog->deleteProductFiles($product);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', "已刪除商品「{$name}」。");
    }

    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update([
            'status' => $product->status === ProductStatus::Active
                ? ProductStatus::Archived
                : ProductStatus::Active,
        ]);
        $product->loadMissing('translations');

        return back()->with(
            'status',
            $product->status === ProductStatus::Active
                ? "已上架商品「{$product->translatedName()}」。"
                : "已下架商品「{$product->translatedName()}」。",
        );
    }

    public function adjustStock(
        AdjustProductStockRequest $request,
        Product $product,
        ProductSku $sku,
    ): RedirectResponse {
        abort_unless($sku->product_id === $product->id, 404);

        try {
            $this->inventory->manualAdjust(
                $sku,
                $request->integer('change_qty'),
                (string) $request->validated('note'),
                $request->user('admin'),
            );
        } catch (InvalidArgumentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('status', "已調整 SKU {$sku->sku_code} 庫存。");
    }

    /**
     * @return array<int, string>
     */
    private function categoryOptions(): array
    {
        return Category::query()
            ->with('translations')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->mapWithKeys(fn (Category $category): array => [
                $category->id => ($category->isRoot() ? '' : '— ').$category->translatedName(),
            ])
            ->all();
    }
}
