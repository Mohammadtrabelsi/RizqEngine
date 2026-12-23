<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Single source of truth for status pills: domain => status => tone.
 * Tones: success, warning, danger, info, brand, neutral.
 */
class UiStatus
{
    public const TONES = ['success', 'warning', 'danger', 'info', 'brand', 'neutral'];

    public const MAP = [
        'payment' => [
            'paid' => 'success',
            'partial' => 'warning',
            'unpaid' => 'danger',
            'refunded' => 'info',
            'draft' => 'neutral',
        ],
        'sale' => [
            'draft' => 'neutral',
            'completed' => 'success',
            'pending' => 'warning',
            'return' => 'danger',
            'cancelled' => 'danger',
        ],
        'stock' => [
            'in_stock' => 'success',
            'low_stock' => 'warning',
            'out_of_stock' => 'danger',
        ],
        'transfer' => [
            'pending' => 'warning',
            'in_transit' => 'info',
            'received' => 'success',
            'cancelled' => 'danger',
        ],
        'register' => [
            'open' => 'success',
            'closed' => 'neutral',
        ],
    ];

    public static function tone(string $domain, ?string $value): string
    {
        return self::MAP[$domain][(string) $value] ?? 'neutral';
    }

    public static function label(string $domain, ?string $value): string
    {
        $key = 'status.'.$value;
        $translated = __($key);

        return $translated !== $key ? $translated : Str::headline((string) $value);
    }
}
