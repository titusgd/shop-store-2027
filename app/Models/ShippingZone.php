<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'country_code',
    'fee_twd',
    'free_shipping_threshold_twd',
    'auto_complete_days',
    'is_active',
    'sort_order',
])]
class ShippingZone extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fee_twd' => 'decimal:2',
            'free_shipping_threshold_twd' => 'decimal:2',
            'auto_complete_days' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return HasMany<ShippingZoneTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(ShippingZoneTranslation::class);
    }

    /**
     * @param  Builder<ShippingZone>  $query
     * @return Builder<ShippingZone>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function translatedName(string $locale = 'zh-TW'): string
    {
        $translation = $this->translations->firstWhere('locale', $locale)
            ?? $this->translations->firstWhere('locale', 'zh-TW');

        return $translation?->name ?? $this->code;
    }
}
