<?php

namespace Tests\Unit;

use App\Support\ThemeConfig;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ThemeConfigTest extends TestCase
{
    #[Test]
    public function it_picks_dark_text_on_light_fills_and_white_text_on_dark_fills(): void
    {
        $this->assertSame(ThemeConfig::DARK_INK, ThemeConfig::onColor('#F5B800'));
        $this->assertSame(ThemeConfig::DARK_INK, ThemeConfig::onColor('#ffff00'));
        $this->assertSame(ThemeConfig::LIGHT_INK, ThemeConfig::onColor('#1D4ED8'));
        $this->assertSame(ThemeConfig::LIGHT_INK, ThemeConfig::onColor('#4f39e0'));
    }

    #[Test]
    public function it_normalizes_hex_values_and_falls_back_when_invalid(): void
    {
        $this->assertSame('#aabbcc', ThemeConfig::normalize('#ABC', '#000000'));
        $this->assertSame('#1d4ed8', ThemeConfig::normalize(' #1D4ED8 ', '#000000'));
        $this->assertSame('#123456', ThemeConfig::normalize('red; } body{', '#123456'));
    }

    #[Test]
    public function it_computes_wcag_luminance_bounds(): void
    {
        $this->assertSame(0.0, ThemeConfig::luminance('#000000'));
        $this->assertEqualsWithDelta(1.0, ThemeConfig::luminance('#ffffff'), 0.001);
    }
}
