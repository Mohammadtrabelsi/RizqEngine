<?php

use App\Support\ThemeConfig;

return [
    'primary' => env('THEME_PRIMARY', ThemeConfig::DEFAULT_PRIMARY),
    'secondary' => env('THEME_SECONDARY', ThemeConfig::DEFAULT_SECONDARY),
];
