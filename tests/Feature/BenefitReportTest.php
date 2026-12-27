<?php

namespace Tests\Feature;

use App\Livewire\Reports\BenefitReport;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\FixedPayment;
use App\Models\MonthlyBudget;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetails;
use App\Models\User;
use App\Services\Reports\BenefitService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\Concerns\SeedsStoreSettings;
use Tests\TestCase;

class BenefitReportTest extends TestCase
{
    use RefreshDatabase, SeedsStoreSettings;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('access_reports', 'web');
        $this->seedStoreSettings();
    }

    /** A completed $100 sale of two units costing $20 each. */
    private function makeSale(Product $product, int $paidCents): Sale
    {
        $sale = Sale::create([
            'date' => '2026-03-10',
            'customer_name' => 'Walk-in',
            'tax_percentage' => 0,
            'tax_amount' => 0,
            'discount_percentage' => 0,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'total_amount' => 10000,
            'paid_amount' => $paidCents,
            'due_amount' => 10000 - $paidCents,
            'status' => 'Completed',
            'payment_status' => $paidCents === 10000 ? 'Paid' : 'Partial',
            'payment_method' => 'Cash',
        ]);

        SaleDetails::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'product_name' => $product->product_name,
            'product_code' => $product->product_code,
            'quantity' => 2,
            'price' => 5000,
            'unit_price' => 5000,
            'sub_total' => 10000,
            'product_discount_amount' => 0,
            'product_discount_type' => 'fixed',
            'product_tax_amount' => 0,
        ]);

        return $sale;
    }

    public function test_it_ignores_incomplete_payments_and_deducts_periodic_charges(): void
    {
        $product = Product::factory()->create(['product_cost' => 20]);

        $this->makeSale($product, 10000);
        $this->makeSale($product, 4000);

        $budget = MonthlyBudget::create(['year' => 2026, 'month' => 3, 'starting_budget' => 0]);
        FixedPayment::create(['monthly_budget_id' => $budget->id, 'label' => 'Rent', 'amount' => 15]);
        FixedPayment::create(['monthly_budget_id' => $budget->id, 'label' => 'Later', 'amount' => 99, 'due_date' => '2026-04-01']);
        Expense::create(['category_id' => ExpenseCategory::factory()->create()->id, 'date' => '2026-03-05', 'amount' => 5]);

        $recap = app(BenefitService::class)->recap('2026-03-01', '2026-03-31');

        $this->assertSame(1, $recap['sales_count']);
        $this->assertEquals(100, $recap['net_revenue']);
        $this->assertEquals(40, $recap['cost_of_goods']);
        $this->assertEquals(20, $recap['charges']);
        $this->assertEquals(40, $recap['benefit']);
        $this->assertSame(1, $recap['incomplete_count']);
        $this->assertEquals(60, $recap['incomplete_due']);
    }

    public function test_the_page_requires_the_reports_permission_and_renders(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('benefit-report.index'))->assertForbidden();

        $user->givePermissionTo('access_reports');

        $this->actingAs($user)->get(route('benefit-report.index'))->assertOk();

        Livewire::actingAs($user)
            ->test(BenefitReport::class)
            ->call('generateReport')
            ->assertHasNoErrors();
    }
}
