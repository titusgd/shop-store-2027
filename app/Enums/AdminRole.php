<?php

namespace App\Enums;

enum AdminRole: string
{
    case SuperAdmin = 'super_admin';
    case Operator = 'operator';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => __('admin.roles.super_admin'),
            self::Operator => __('admin.roles.operator'),
        };
    }
}
