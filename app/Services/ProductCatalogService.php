<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Product;
use App\Models\ProductOption;
use App\Models\ProductOptionValue;
use App\Models\ProductSku;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductCatalogService
{
    public function __construct(private InventoryService $inventory) {}

    /**
     * @param  array<string, array{name?: string|null, short_description?: string|null, description?: string|null}>  $translations
     */
    public function syncTranslations(Product $product, array $translations): void
    {
        foreach (['zh-TW', 'zh-CN'] as $locale) {
            $payload = $translations[$locale] ?? [];
            $name = trim((string) ($payload['name'] ?? ''));
            $short = isset($payload['short_description']) ? trim((string) $payload['short_description']) : null;
            $description = isset($payload['description']) ? trim((string) $payload['description']) : null;

            if ($locale === 'zh-CN' && $name === '' && blank($short) && blank($description)) {
                $product->translations()->where('locale', $locale)->delete();

                continue;
            }

            if ($name === '') {
                continue;
            }

            $product->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'name' => $name,
                    'short_description' => $short !== '' ? $short : null,
                    'description' => $description !== '' ? $description : null,
                ],
            );
        }
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    public function storeImages(Product $product, array $files): void
    {
        $sort = (int) $product->images()->max('sort_order');
        $hasPrimary = $product->images()->where('is_primary', true)->exists();

        foreach ($files as $index => $file) {
            $path = $file->store(Product::IMAGE_DIRECTORY, Product::IMAGE_DISK);
            $product->images()->create([
                'path' => $path,
                'is_primary' => ! $hasPrimary && $index === 0,
                'sort_order' => ++$sort,
            ]);
            $hasPrimary = true;
        }
    }

    /**
     * @param  array<int, int|string>  $imageIds
     */
    public function removeImages(Product $product, array $imageIds): void
    {
        $images = $product->images()->whereIn('id', $imageIds)->get();

        foreach ($images as $image) {
            $image->deleteFile();
            $image->delete();
        }

        if (! $product->images()->where('is_primary', true)->exists()) {
            $first = $product->images()->orderBy('sort_order')->orderBy('id')->first();
            $first?->update(['is_primary' => true]);
        }
    }

    public function setPrimaryImage(Product $product, ?int $imageId): void
    {
        if ($imageId === null) {
            return;
        }

        $product->images()->update(['is_primary' => false]);
        $product->images()->whereKey($imageId)->update(['is_primary' => true]);
    }

    /**
     * Sync single default SKU (no option bindings).
     *
     * @param  array{id?: int|null, sku_code: string, price_twd: float|int|string, stock_qty?: int|null, weight_grams?: int|null, is_active?: bool}  $payload
     */
    public function syncSingleSku(Product $product, array $payload, ?Admin $admin, bool $isCreate): ProductSku
    {
        $this->clearOptions($product);

        $sku = null;
        if (! empty($payload['id'])) {
            $sku = $product->skus()->whereKey($payload['id'])->first();
        }

        if ($sku === null) {
            $sku = $product->skus()->first();
        }

        $attributes = [
            'sku_code' => $payload['sku_code'],
            'price_twd' => $payload['price_twd'],
            'weight_grams' => $payload['weight_grams'] ?? null,
            'is_active' => (bool) ($payload['is_active'] ?? true),
        ];

        if ($sku === null) {
            $attributes['stock_qty'] = (int) ($payload['stock_qty'] ?? 0);
            $sku = $product->skus()->create($attributes);
            $this->inventory->recordInitialStock($sku, $admin);
        } else {
            $sku->update($attributes);
            // Soft-delete other leftover SKUs when switching back to single mode.
            $product->skus()->whereKeyNot($sku->id)->each(function (ProductSku $extra): void {
                $extra->optionValues()->detach();
                $extra->delete();
            });
        }

        $product->update([
            'base_price_twd' => $sku->price_twd,
        ]);

        return $sku;
    }

    /**
     * Rebuild options/values and upsert SKU rows for multi-variant products.
     *
     * @param  array<int, array{name: array{zh-TW: string, zh-CN?: string|null}, values: array<int, array{zh-TW: string, zh-CN?: string|null}>}>  $optionsPayload
     * @param  array<int, array{id?: int|null, sku_code: string, price_twd: float|int|string, stock_qty?: int|null, weight_grams?: int|null, is_active?: bool, value_indexes?: array<int, int>}>  $skusPayload
     * @return Collection<int, ProductSku>
     */
    public function syncVariantSkus(Product $product, array $optionsPayload, array $skusPayload, ?Admin $admin, bool $isCreate): Collection
    {
        $this->clearOptions($product);

        /** @var array<int, array<int, ProductOptionValue>> $valueMap optionIndex => [valueIndex => ProductOptionValue] */
        $valueMap = [];

        foreach (array_values($optionsPayload) as $optionIndex => $optionData) {
            $option = $product->options()->create(['sort_order' => $optionIndex + 1]);
            $option->translations()->create([
                'locale' => 'zh-TW',
                'name' => trim((string) $optionData['name']['zh-TW']),
            ]);
            $cnName = trim((string) ($optionData['name']['zh-CN'] ?? ''));
            if ($cnName !== '') {
                $option->translations()->create([
                    'locale' => 'zh-CN',
                    'name' => $cnName,
                ]);
            }

            foreach (array_values($optionData['values'] ?? []) as $valueIndex => $valueData) {
                $value = $option->values()->create(['sort_order' => $valueIndex + 1]);
                $value->translations()->create([
                    'locale' => 'zh-TW',
                    'value' => trim((string) $valueData['zh-TW']),
                ]);
                $cnValue = trim((string) ($valueData['zh-CN'] ?? ''));
                if ($cnValue !== '') {
                    $value->translations()->create([
                        'locale' => 'zh-CN',
                        'value' => $cnValue,
                    ]);
                }
                $valueMap[$optionIndex][$valueIndex] = $value;
            }
        }

        $keptIds = [];
        $created = collect();

        foreach (array_values($skusPayload) as $row) {
            $attributes = [
                'sku_code' => $row['sku_code'],
                'price_twd' => $row['price_twd'],
                'weight_grams' => $row['weight_grams'] ?? null,
                'is_active' => (bool) ($row['is_active'] ?? true),
            ];

            $sku = null;
            if (! empty($row['id'])) {
                $sku = $product->skus()->whereKey($row['id'])->first();
            }

            if ($sku === null) {
                $attributes['stock_qty'] = (int) ($row['stock_qty'] ?? 0);
                $sku = $product->skus()->create($attributes);
                $this->inventory->recordInitialStock($sku, $admin);
            } else {
                $sku->update($attributes);
            }

            $valueIds = [];
            foreach ($row['value_indexes'] ?? [] as $optionIndex => $valueIndex) {
                if (isset($valueMap[(int) $optionIndex][(int) $valueIndex])) {
                    $valueIds[] = $valueMap[(int) $optionIndex][(int) $valueIndex]->id;
                }
            }
            $sku->optionValues()->sync($valueIds);

            $keptIds[] = $sku->id;
            $created->push($sku);
        }

        $product->skus()->whereNotIn('id', $keptIds)->each(function (ProductSku $sku): void {
            $sku->optionValues()->detach();
            $sku->delete();
        });

        $minPrice = $created->min('price_twd') ?? 0;
        $product->update(['base_price_twd' => $minPrice]);

        return $created;
    }

    public function resolveSlug(?string $slug, ?string $fallbackName, ?Product $product = null): string
    {
        $resolved = filled($slug) ? Str::lower($slug) : Str::slug((string) $fallbackName);

        if ($resolved === '') {
            $resolved = 'product-'.Str::lower(Str::random(6));
        }

        $base = $resolved;
        $suffix = 1;

        while (
            Product::query()
                ->where('slug', $resolved)
                ->when($product !== null, fn ($query) => $query->whereKeyNot($product->id))
                ->exists()
        ) {
            $resolved = $base.'-'.$suffix;
            $suffix++;
        }

        return $resolved;
    }

    public function deleteProductFiles(Product $product): void
    {
        foreach ($product->images as $image) {
            $image->deleteFile();
        }

        foreach ($product->skus as $sku) {
            if (filled($sku->image_path)) {
                Storage::disk('public')->delete($sku->image_path);
            }
        }
    }

    private function clearOptions(Product $product): void
    {
        foreach ($product->options()->with('values')->get() as $option) {
            /** @var ProductOption $option */
            foreach ($option->values as $value) {
                /** @var ProductOptionValue $value */
                $value->skus()->detach();
                $value->translations()->delete();
                $value->delete();
            }
            $option->translations()->delete();
            $option->delete();
        }
    }
}
