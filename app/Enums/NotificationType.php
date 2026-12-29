<?php

namespace App\Enums;

/**
 * The admin-notification categories that can be switched on or off under
 * Settings → Notifications.
 */
enum NotificationType: string
{
    case Products = 'products';
    case Orders = 'orders';
    case Categories = 'categories';
    case Payments = 'payments';
    case Reports = 'reports';
    case Suppliers = 'suppliers';
    case Incomplete = 'incomplete';

    public function label(): string
    {
        return __('notifications.types.'.$this->value);
    }

    public function hint(): string
    {
        return __('notifications.hints.'.$this->value);
    }
}
