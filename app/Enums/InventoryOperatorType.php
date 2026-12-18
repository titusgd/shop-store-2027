<?php

namespace App\Enums;

enum InventoryOperatorType: string
{
    case System = 'system';
    case User = 'user';
    case Admin = 'admin';
}
