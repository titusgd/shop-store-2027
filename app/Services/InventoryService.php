<?php

namespace App\Services;

use App\Enums\InventoryLogType;
use App\Enums\InventoryOperatorType;
use App\Models\Admin;
use App\Models\InventoryLog;
use App\Models\ProductSku;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryService
{
    /**
     * Manually adjust SKU stock and write an audit log (AC-10).
     */
    public function manualAdjust(ProductSku $sku, int $changeQty, string $note, Admin $admin): InventoryLog
    {
        if ($changeQty === 0) {
            throw new InvalidArgumentException('調整數量不可為 0。');
        }

        $note = trim($note);

        if ($note === '') {
            throw new InvalidArgumentException('請填寫庫存調整原因。');
        }

        return DB::transaction(function () use ($sku, $changeQty, $note, $admin): InventoryLog {
            /** @var ProductSku $locked */
            $locked = ProductSku::query()->whereKey($sku->id)->lockForUpdate()->firstOrFail();

            $before = (int) $locked->stock_qty;
            $after = $before + $changeQty;

            if ($after < 0) {
                throw new InvalidArgumentException('調整後庫存不可為負數。');
            }

            $locked->update(['stock_qty' => $after]);

            return InventoryLog::query()->create([
                'product_sku_id' => $locked->id,
                'change_qty' => $changeQty,
                'before_qty' => $before,
                'after_qty' => $after,
                'type' => InventoryLogType::ManualAdjust,
                'operator_type' => InventoryOperatorType::Admin,
                'operator_id' => $admin->id,
                'note' => $note,
                'created_at' => now(),
            ]);
        });
    }

    /**
     * Record initial stock when a SKU is first created with stock > 0.
     */
    public function recordInitialStock(ProductSku $sku, ?Admin $admin = null, string $note = '建立商品初始庫存'): ?InventoryLog
    {
        if ($sku->stock_qty <= 0) {
            return null;
        }

        return InventoryLog::query()->create([
            'product_sku_id' => $sku->id,
            'change_qty' => (int) $sku->stock_qty,
            'before_qty' => 0,
            'after_qty' => (int) $sku->stock_qty,
            'type' => InventoryLogType::ManualAdjust,
            'operator_type' => $admin ? InventoryOperatorType::Admin : InventoryOperatorType::System,
            'operator_id' => $admin?->id,
            'note' => $note,
            'created_at' => now(),
        ]);
    }
}
