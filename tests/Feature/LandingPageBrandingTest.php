<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsStoreSettings;
use Tests\TestCase;

class LandingPageBrandingTest extends TestCase
{
    use RefreshDatabase;
    use SeedsStoreSettings;

    public function test_it_shows_the_client_and_platform_descriptions_and_promotions(): void
    {
        $this->seedStoreSettings([
            'client_name' => 'Acme Market',
            'client_description' => 'Neighbourhood grocer.',
            'client_promotion' => 'Free delivery this week.',
            'platform_description' => 'Our till software.',
            'platform_promotion' => 'One month free.',
        ]);

        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee(['Acme Market', 'Neighbourhood grocer.', 'Our till software.'])
            ->assertSeeInOrder(['Free delivery this week.', 'One month free.']);
    }

    public function test_it_hides_the_client_and_promotions_until_they_are_filled_in(): void
    {
        $this->seedStoreSettings();

        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee(__('landing.platform_description'))
            ->assertDontSee('data-brand="client"', false)
            ->assertDontSee('data-promotion', false);
    }
}
