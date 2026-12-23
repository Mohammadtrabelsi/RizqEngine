<?php

namespace Tests\Feature;

use App\Livewire\Pos\Checkout;
use App\Models\Customer;
use App\Models\User;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\SeedsStoreSettings;
use Tests\TestCase;

class PosCheckoutPageTest extends TestCase
{
    use RefreshDatabase;
    use SeedsStoreSettings;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedStoreSettings();
    }

    private function addToCart(): void
    {
        Cart::instance('sale')->add([
            'id' => 1, 'name' => 'Widget', 'qty' => 2, 'price' => 10, 'weight' => 1,
            'options' => [
                'product_discount' => 0, 'product_discount_type' => 'fixed', 'sub_total' => 20,
                'code' => 'W1', 'stock' => 50, 'unit' => 'pc', 'product_tax' => 0, 'unit_price' => 10,
            ],
        ]);
    }

    public function test_proceed_redirects_to_the_checkout_page(): void
    {
        $this->actingAs(User::factory()->create());
        $customer = Customer::factory()->create();
        $this->addToCart();

        Livewire::test(Checkout::class, ['cartInstance' => 'sale', 'customers' => collect([$customer])])
            ->set('customer_id', $customer->id)
            ->call('proceed')
            ->assertRedirect(route('app.pos.checkout'));

        $this->get(route('app.pos.checkout'))
            ->assertOk()
            ->assertSee($customer->customer_name)
            ->assertSee('id="checkout-form"', false)
            // 2 x 10, with both decimals for the money mask.
            ->assertSee('name="total_amount" value="20.00"', false);
    }

    public function test_checkout_page_without_a_cart_returns_to_pos(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('app.pos.checkout'))
            ->assertRedirect(route('app.pos.index', ['resume' => 1]));
    }

    public function test_returning_to_pos_restores_the_cart(): void
    {
        $this->actingAs(User::factory()->create());
        $this->addToCart();
        session()->put('pos_checkout', ['customer_id' => 7, 'tax_percentage' => 5, 'discount_percentage' => 0, 'shipping_amount' => 3.0]);

        Livewire::test(Checkout::class, ['cartInstance' => 'sale', 'customers' => collect()])
            ->assertSet('customer_id', 7)
            ->assertSet('global_tax', 5)
            ->assertSet('quantity.1', 2);
    }
}
