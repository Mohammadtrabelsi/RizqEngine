<?php

use App\Support\ThemeConfig;

it('picks dark text on light fills and white text on dark fills', function () {
    expect(ThemeConfig::onColor('#F5B800'))->toBe(ThemeConfig::DARK_INK)
        ->and(ThemeConfig::onColor('#ffff00'))->toBe(ThemeConfig::DARK_INK)
        ->and(ThemeConfig::onColor('#1D4ED8'))->toBe(ThemeConfig::LIGHT_INK)
        ->and(ThemeConfig::onColor('#4f39e0'))->toBe(ThemeConfig::LIGHT_INK);
});

it('normalizes hex values and falls back when invalid', function () {
    expect(ThemeConfig::normalize('#ABC', '#000000'))->toBe('#aabbcc')
        ->and(ThemeConfig::normalize(' #1D4ED8 ', '#000000'))->toBe('#1d4ed8')
        ->and(ThemeConfig::normalize('red; } body{', '#123456'))->toBe('#123456');
});

it('computes WCAG luminance bounds', function () {
    expect(ThemeConfig::luminance('#000000'))->toBe(0.0)
        ->and(ThemeConfig::luminance('#ffffff'))->toEqualWithDelta(1.0, 0.001);
});
