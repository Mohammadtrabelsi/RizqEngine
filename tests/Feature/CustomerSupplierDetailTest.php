<?php

namespace Tests\Feature;

use App\Livewire\Customers\CustomerIndex;
use App\Livewire\Customers\CustomerShow;
use App\Livewire\Suppliers\SupplierShow;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use App\Models\Sale;
use App\Models\SalePayment;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\CurrencyDatabaseSeeder;
use Database\Seeders\SettingDatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class CustomerSupplierDetailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([CurrencyDatabaseSeeder::class, SettingDatabaseSeeder::class]);
    }

    private function actingWith(string ...$permissions): User
    {
        $user = User::factory()->create();

        foreach ($permissions as $permission) {
            $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        }

        $this->actingAs($user);

        return $user;
    }

    public function test_customer_detail_lists_orders_payments_and_credit(): void
    {
        $this->actingWith('show_customers');

        $customer = Customer::factory()->create([
            'credit_limit' => 500_00,
            'current_balance' => 60_00,
        ]);

        $sale = Sale::create([
            'date' => now()->toDateString(),
            'reference' => 'SL-TEST-1',
            'customer_id' => $customer->id,
            'customer_name' => $customer->customer_name,
            'tax_percentage' => 0,
            'discount_percentage' => 0,
            'shipping_amount' => 0,
            'paid_amount' => 40_00,
            'total_amount' => 100_00,
            'due_amount' => 60_00,
            'status' => 'Completed',
            'payment_status' => 'Partial',
            'payment_method' => 'Cash',
            'tax_amount' => 0,
            'discount_amount' => 0,
        ]);

        SalePayment::create([
            'date' => now()->toDateString(),
            'reference' => 'PAY-TEST-1',
            'amount' => 40,
            'sale_id' => $sale->id,
            'payment_method' => 'Cash',
        ]);

        $sale->saleDetails()->create([
            'product_name' => 'Test Widget',
            'product_code' => 'TW-1',
            'quantity' => 3,
            'price' => 100_00,
            'unit_price' => 100_00,
            'sub_total' => 100_00,
            'product_discount_amount' => 0,
            'product_tax_amount' => 0,
        ]);

        Livewire::test(CustomerShow::class, ['customer' => $customer])
            ->assertOk()
            ->assertSee('Test Widget')
            ->assertSee(__('customer.products_bought'))
            ->assertSee(__('customer.payment_not_completed'))
            ->assertSee($sale->reference)
            ->assertSee('PAY-TEST-1')
            ->assertSee(__('customer.credit_details'))
            ->assertSee(__('customer.allowed'));
    }

    public function test_customer_list_shows_a_profile_summary(): void
    {
        $this->actingWith('access_customers', 'show_customers');

        $customer = Customer::factory()->create();

        Sale::create([
            'date' => now()->toDateString(),
            'customer_id' => $customer->id,
            'customer_name' => $customer->customer_name,
            'paid_amount' => 0,
            'total_amount' => 123_00,
            'due_amount' => 123_00,
            'status' => 'Completed',
            'payment_status' => 'Unpaid',
            'payment_method' => 'Cash',
        ]);

        Livewire::test(CustomerIndex::class)
            ->assertOk()
            ->assertSee(__('customer.total_due'))
            ->assertSee('123');
    }

    public function test_supplier_detail_lists_orders_payments_and_payable(): void
    {
        $this->actingWith('show_suppliers');

        $supplier = Supplier::factory()->create();

        $purchase = Purchase::create([
            'date' => now()->toDateString(),
            'reference' => 'PR-TEST-1',
            'supplier_id' => $supplier->id,
            'supplier_name' => $supplier->supplier_name,
            'tax_percentage' => 0,
            'discount_percentage' => 0,
            'shipping_amount' => 0,
            'paid_amount' => 30_00,
            'total_amount' => 90_00,
            'due_amount' => 60_00,
            'status' => 'Completed',
            'payment_status' => 'Partial',
            'payment_method' => 'Cash',
            'tax_amount' => 0,
            'discount_amount' => 0,
        ]);

        PurchasePayment::create([
            'date' => now()->toDateString(),
            'reference' => 'PPAY-TEST-1',
            'amount' => 30,
            'purchase_id' => $purchase->id,
            'payment_method' => 'Cash',
        ]);

        Livewire::test(SupplierShow::class, ['supplier' => $supplier])
            ->assertOk()
            ->assertSee($purchase->reference)
            ->assertSee('PPAY-TEST-1')
            ->assertSee(__('supplier.amount_owed'));
    }
}
