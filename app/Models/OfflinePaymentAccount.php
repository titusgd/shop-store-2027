<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'currency_code',
    'title',
    'bank_code',
    'bank_name',
    'account_name',
    'account_number',
    'qr_image_path',
    'instructions_zh_tw',
    'instructions_zh_cn',
    'is_active',
    'sort_order',
])]
class OfflinePaymentAccount extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<OfflinePaymentAccount>  $query
     * @return Builder<OfflinePaymentAccount>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
