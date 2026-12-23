<?php

namespace Tests\Feature;

use App\Livewire\Pos\CustomerSelect;
use App\Livewire\Pos\Payment;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\Concerns\SeedsStoreSettings;
use Tests\TestCase;

class PosPaymentTest extends TestCase
{
    use RefreshDatabase;
    use SeedsStoreSettings;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedStoreSettings();
        $this->actingAs(User::factory()->create());
        Gate::before(fn () => true);
    }

    /**
     * A payment with one product picked, the way the product list adds it.
     */
    private function paymentWithProduct(): Testable
    {
        $product = Product::factory()->create(['product_quantity' => 50, 'product_price' => 10]);

        return Livewire::test(Payment::class, ['cartInstance' => 'sale'])
            ->call('productSelected', $product->fresh()->toArray());
    }

    public function test_pos_page_shows_the_three_components(): void
    {
        $this->get(route('app.pos.index'))
            ->assertOk()
            ->assertSeeLivewire(CustomerSelect::class)
            ->assertSeeLivewire('pos.product-list')
            ->assertSeeLivewire(Payment::class);
    }

    public function test_selecting_a_customer_notifies_the_payment(): void
    {
        Livewire::test(CustomerSelect::class, ['customers' => collect()])
            ->set('customer_id', 7)
            ->assertDispatched('posCustomerSelected', customerId: 7);
    }

    public function test_submit_creates_the_sale(): void
    {
        $customer = Customer::factory()->create();

        $payment = $this->paymentWithProduct();
        $total = number_format((float) Cart::instance('sale')->total(), 2, '.', '');

        $payment->assertSet('paid_amount', $total)
            ->dispatch('posCustomerSelected', customerId: $customer->id)
            ->set('payment_method', 'Cheque')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect(route('sales.index'));

        $sale = Sale::sole();
        $this->assertSame($customer->id, (int) $sale->customer_id);
        $this->assertSame('Cheque', $sale->payment_method);
        $this->assertTrue(Cart::instance('sale')->content()->isEmpty());
    }

    public function test_submit_needs_a_customer(): void
    {
        $this->paymentWithProduct()
            ->call('submit')
            ->assertHasErrors('customer_id');

        $this->assertSame(0, Sale::count());
    }
}
