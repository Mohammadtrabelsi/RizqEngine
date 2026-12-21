<?php

namespace App\Support;

/**
 * Brand colours that feed the runtime CSS variables (--site-primary,
 * --site-secondary, --color-on-brand, --color-on-accent).
 */
class ThemeConfig
{
    public const DEFAULT_PRIMARY = '#4f39e0';

    public const DEFAULT_SECONDARY = '#f5b800';

    public const DARK_INK = '#1c1917';

    public const LIGHT_INK = '#ffffff';

    /** Relative luminance above which dark text is used on a fill. */
    public const LUMINANCE_THRESHOLD = 0.18;

    public static function primary(): string
    {
        return self::normalize((string) config('theme.primary', self::DEFAULT_PRIMARY), self::DEFAULT_PRIMARY);
    }

    public static function secondary(): string
    {
        return self::normalize((string) config('theme.secondary', self::DEFAULT_SECONDARY), self::DEFAULT_SECONDARY);
    }

    /** Return a valid #rrggbb (expanding #rgb), or the fallback. */
    public static function normalize(string $hex, string $fallback): string
    {
        $hex = strtolower(trim($hex));
        if (preg_match('/^#([0-9a-f])([0-9a-f])([0-9a-f])$/', $hex, $m)) {
            return '#'.$m[1].$m[1].$m[2].$m[2].$m[3].$m[3];
        }

        return preg_match('/^#[0-9a-f]{6}$/', $hex) ? $hex : strtolower($fallback);
    }

    /** WCAG relative luminance (0 = black, 1 = white). */
    public static function luminance(string $hex): float
    {
        $hex = self::normalize($hex, '#000000');
        $channels = array_map(function (string $c): float {
            $v = hexdec($c) / 255;

            return $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
        }, str_split(substr($hex, 1), 2));

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    /** Readable text colour for a given fill. */
    public static function onColor(string $hex): string
    {
        return self::luminance($hex) > self::LUMINANCE_THRESHOLD ? self::DARK_INK : self::LIGHT_INK;
    }
}
