<?php

namespace App\Models;

use App\Enums\InventoryLogType;
use App\Enums\InventoryOperatorType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'product_sku_id',
    'change_qty',
    'before_qty',
    'after_qty',
    'type',
    'reference_type',
    'reference_id',
    'operator_type',
    'operator_id',
    'note',
    'created_at',
])]
class InventoryLog extends Model
{
    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'change_qty' => 'integer',
            'before_qty' => 'integer',
            'after_qty' => 'integer',
            'type' => InventoryLogType::class,
            'operator_type' => InventoryOperatorType::class,
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<ProductSku, $this>
     */
    public function sku(): BelongsTo
    {
        return $this->belongsTo(ProductSku::class, 'product_sku_id');
    }

    /**
     * @return BelongsTo<Admin, $this>
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'operator_id');
    }
}
