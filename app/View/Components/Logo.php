<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Le Bon Plan logo mark with an optional wordmark.
 */
class Logo extends Component
{
    public function __construct(
        public int $size = 24,
        public ?string $label = null,
    ) {}

    public function render(): View
    {
        return view('components.logo');
    }
}
