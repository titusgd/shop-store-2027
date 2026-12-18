<?php

namespace App\Enums;

enum InventoryLogType: string
{
    case OrderReserve = 'order_reserve';
    case OrderCancelRelease = 'order_cancel_release';
    case ManualAdjust = 'manual_adjust';

    public function label(): string
    {
        return match ($this) {
            self::OrderReserve => '下單預扣',
            self::OrderCancelRelease => '取消回補',
            self::ManualAdjust => '人工調整',
        };
    }
}
