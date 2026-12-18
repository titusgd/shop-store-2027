<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['product_option_id', 'sort_order'])]
class ProductOptionValue extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<ProductOption, $this>
     */
    public function option(): BelongsTo
    {
        return $this->belongsTo(ProductOption::class, 'product_option_id');
    }

    /**
     * @return HasMany<ProductOptionValueTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(ProductOptionValueTranslation::class);
    }

    /**
     * @return BelongsToMany<ProductSku, $this>
     */
    public function skus(): BelongsToMany
    {
        return $this->belongsToMany(ProductSku::class, 'product_sku_option_value');
    }

    public function translatedValue(string $locale = 'zh-TW'): string
    {
        $translation = $this->translations->firstWhere('locale', $locale)
            ?? $this->translations->firstWhere('locale', 'zh-TW');

        return $translation?->value ?? '';
    }
}
