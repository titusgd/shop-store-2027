<?php

namespace App\Models;

use Database\Factories\ProductSkuFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'product_id',
    'sku_code',
    'price_twd',
    'stock_qty',
    'weight_grams',
    'image_path',
    'is_active',
])]
class ProductSku extends Model
{
    /** @use HasFactory<ProductSkuFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_twd' => 'decimal:2',
            'stock_qty' => 'integer',
            'weight_grams' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsToMany<ProductOptionValue, $this>
     */
    public function optionValues(): BelongsToMany
    {
        return $this->belongsToMany(ProductOptionValue::class, 'product_sku_option_value');
    }

    /**
     * @return HasMany<InventoryLog, $this>
     */
    public function inventoryLogs(): HasMany
    {
        return $this->hasMany(InventoryLog::class)->latest('created_at');
    }

    /**
     * @param  Builder<ProductSku>  $query
     * @return Builder<ProductSku>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function imageUrl(): ?string
    {
        if (blank($this->image_path)) {
            return null;
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function label(string $locale = 'zh-TW'): string
    {
        $this->loadMissing('optionValues.translations', 'optionValues.option.translations');

        $parts = $this->optionValues
            ->map(fn (ProductOptionValue $value): string => $value->translatedValue($locale))
            ->filter()
            ->values();

        if ($parts->isEmpty()) {
            return $this->sku_code;
        }

        return $parts->implode(' / ');
    }
}
