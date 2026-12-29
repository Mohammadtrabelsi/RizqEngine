<?php

namespace App\Livewire;

use App\Services\Seo\StructuredDataService;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Throwable;

class LandingPage extends Component
{
    /**
     * The platform and the client running it, each with its description and promotion.
     * The client entry is absent until a client name is set.
     *
     * @return array<string, array{name: string, logo: ?string, description: ?string, promotion: ?string}>
     */
    #[Computed]
    public function brands(): array
    {
        try {
            $settings = settings();
        } catch (Throwable) {
            $settings = null;
        }

        $brands = [
            'platform' => [
                'name' => 'RizqEngine',
                'logo' => null,
                'description' => $settings?->platform_description ?: __('landing.platform_description'),
                'promotion' => $settings?->platform_promotion,
            ],
        ];

        if ($settings?->client_name) {
            $brands['client'] = [
                'name' => $settings->client_name,
                'logo' => client_logo_url(),
                'description' => $settings->client_description,
                'promotion' => $settings->client_promotion,
            ];
        }

        return $brands;
    }

    #[Computed]
    public function stats(): array
    {
        return [
            ['value' => '1 002', 'label' => __('landing.stat.skus')],
            ['value' => '<150ms', 'label' => __('landing.stat.till')],
            ['value' => '14', 'label' => __('landing.stat.roles')],
        ];
    }

    #[Computed]
    public function features(): array
    {
        return [
            ['title' => __('feature.products.title'), 'body' => __('feature.products.body')],
            ['title' => __('feature.sales.title'), 'body' => __('feature.sales.body')],
            ['title' => __('feature.purchases.title'), 'body' => __('feature.purchases.body')],
            ['title' => __('feature.roles.title'), 'body' => __('feature.roles.body'), 'anchor' => 'access'],
            ['title' => __('feature.reporting.title'), 'body' => __('feature.reporting.body'), 'anchor' => 'reporting'],
            ['title' => __('feature.expenses.title'), 'body' => __('feature.expenses.body')],
        ];
    }

    /** Static hero illustration data — not real cart state. */
    #[Computed]
    public function mockCart(): array
    {
        return [
            ['name' => 'Espresso beans 1kg', 'qty' => 2, 'price' => 42.00, 'highlight' => false],
            ['name' => 'Paper cups 8oz (50)', 'qty' => 4, 'price' => 12.15, 'highlight' => false],
            ['name' => 'Filter papers V60', 'qty' => 1, 'price' => 51.90, 'highlight' => true],
        ];
    }

    public function render(StructuredDataService $structuredData)
    {
        return view('livewire.landing-page')->layout('layouts.redesign', [
            'structuredData' => $structuredData->forLandingPage(),
        ]);
    }
}
