@php
    use App\Support\ThemeConfig;
    $__primary = ThemeConfig::primary();
    $__secondary = ThemeConfig::secondary();
@endphp
<style id="site-theme">
    :root {
        --site-primary: {{ $__primary }};
        --site-secondary: {{ $__secondary }};
        --color-on-brand: {{ ThemeConfig::onColor($__primary) }};
        --color-on-accent: {{ ThemeConfig::onColor($__secondary) }};
    }
</style>
