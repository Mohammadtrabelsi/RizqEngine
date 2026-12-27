<?php

namespace App\Enums;

/**
 * Lifecycle state of a physical stock count.
 *
 *  - Draft:     counting in progress, stock untouched.
 *  - Validated: the differences have been applied to stock.
 *  - Cancelled: abandoned without touching stock.
 */
enum InventoryStatus: string
{
    case Draft = 'draft';
    case Validated = 'validated';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return __('inventories.status_'.$this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'secondary',
            self::Validated => 'success',
            self::Cancelled => 'danger',
        };
    }
}
