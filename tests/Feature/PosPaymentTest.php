<?php

namespace Tests\Feature;

use App\Livewire\Pos\CustomerSelect;
use App\Livewire\Pos\Payment;
use App\Livewire\ProductCart;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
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

    public function test_discount_and_shipping_are_off_by_default(): void
    {
        $customer = Customer::factory()->create();

        $payment = $this->paymentWithProduct()
            ->assertDontSeeHtml('id="discount_percentage"')
            ->assertDontSeeHtml('id="shipping_amount"')
            ->set('global_discount', 50)
            ->set('shipping', 25)
            ->dispatch('posCustomerSelected', customerId: $customer->id)
            ->call('submit')
            ->assertHasNoErrors();

        $sale = Sale::sole();
        $this->assertSame(0, (int) $sale->discount_percentage);
        $this->assertEquals(0, $sale->shipping_amount);
    }

    public function test_discount_and_shipping_show_when_enabled(): void
    {
        $this->patch(route('settings.pos.update'), [
            'pos_discount_enabled' => '1',
            'pos_shipping_enabled' => '1',
        ])->assertRedirect(route('settings.pos'));

        $this->paymentWithProduct()
            ->assertSeeHtml('id="discount_percentage"')
            ->assertSeeHtml('id="shipping_amount"');

        $this->get(route('settings.pos'))->assertOk();
    }

    public static function cartComponents(): array
    {
        return ['pos' => [Payment::class], 'documents' => [ProductCart::class]];
    }

    #[DataProvider('cartComponents')]
    public function test_cart_actions_accept_a_row_id_from_before_the_last_change(string $component): void
    {
        $product = Product::factory()->create(['product_quantity' => 50, 'product_price' => 10]);

        $cart = Livewire::test($component, ['cartInstance' => 'sale'])
            ->call('productSelected', $product->fresh()->toArray());
        $staleRowId = Cart::instance('sale')->content()->first()->rowId;

        $cart->set("quantity.{$product->id}", 2)->call('updateQuantity', $staleRowId, $product->id);
        $this->assertFalse(Cart::instance('sale')->content()->has($staleRowId));

        $cart->set("quantity.{$product->id}", 3)->call('updateQuantity', $staleRowId, $product->id);
        $this->assertEquals(3, Cart::instance('sale')->content()->sole()->qty);

        $cart->call('removeItem', $staleRowId, $product->id);
        $this->assertTrue(Cart::instance('sale')->content()->isEmpty());

        // The line is gone: nothing left to change, and no error.
        $cart->call('updateQuantity', $staleRowId, $product->id)->assertOk();
    }

    #[DataProvider('cartComponents')]
    public function test_a_zero_quantity_removes_the_line(string $component): void
    {
        $product = Product::factory()->create(['product_quantity' => 50, 'product_price' => 10]);

        $cart = Livewire::test($component, ['cartInstance' => 'sale'])
            ->call('productSelected', $product->fresh()->toArray());
        $rowId = Cart::instance('sale')->content()->first()->rowId;

        $cart->set("quantity.{$product->id}", 0)
            ->call('updateQuantity', $rowId, $product->id)
            ->assertOk();

        $this->assertTrue(Cart::instance('sale')->content()->isEmpty());
    }
}
