<?php

namespace Tests\Feature;

use App\Livewire\OldPayments\OldPaymentForm;
use App\Livewire\OldPayments\OldPaymentIndex;
use App\Livewire\OldPayments\OldPaymentShow;
use App\Models\Customer;
use App\Models\OldPayment;
use App\Models\Sale;
use App\Models\User;
use App\Services\OldPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\Concerns\SeedsStoreSettings;
use Tests\TestCase;

class OldPaymentTest extends TestCase
{
    use RefreshDatabase, SeedsStoreSettings;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedStoreSettings();
    }

    private function sale(Customer $customer, string $date, int $total, int $paid = 0): Sale
    {
        return Sale::create([
            'date' => $date,
            'customer_id' => $customer->id,
            'customer_name' => $customer->customer_name,
            'total_amount' => $total,
            'paid_amount' => $paid,
            'due_amount' => $total - $paid,
            'status' => 'Completed',
            'payment_status' => $paid > 0 ? 'Partial' : 'Unpaid',
            'payment_method' => 'Cash',
        ]);
    }

    private function pay(Customer $customer, float $amount): OldPayment
    {
        return app(OldPaymentService::class)->pay($customer, [
            'date' => '2026-12-27',
            'amount' => $amount,
            'payment_method' => 'Cash',
        ]);
    }

    public function test_the_amount_pays_the_oldest_sales_first(): void
    {
        $customer = Customer::factory()->create(['current_balance' => 250_00]);
        // Created out of date order on purpose.
        $newest = $this->sale($customer, '2026-03-01', 100_00);
        $oldest = $this->sale($customer, '2026-01-01', 100_00, 40_00);
        $middle = $this->sale($customer, '2026-02-01', 100_00);
        $other = $this->sale(Customer::factory()->create(), '2025-01-01', 100_00);

        $oldPayment = $this->pay($customer, 110.00);

        $this->assertSame([0.0, 'Paid'], [(float) $oldest->fresh()->due_amount, $oldest->fresh()->payment_status]);
        $this->assertSame([50.0, 'Partial'], [(float) $middle->fresh()->due_amount, $middle->fresh()->payment_status]);
        $this->assertSame([100.0, 'Unpaid'], [(float) $newest->fresh()->due_amount, $newest->fresh()->payment_status]);
        $this->assertSame(100.0, (float) $other->fresh()->due_amount);
        $this->assertSame(140_00, (int) $customer->fresh()->current_balance);
        $this->assertStringStartsWith('OP-', $oldPayment->reference);
        $this->assertSame(
            [[$oldest->id, 60_00], [$middle->id, 50_00]],
            $oldPayment->salePayments()->orderBy('id')->get()
                ->map(fn ($payment) => [$payment->sale_id, (int) $payment->getRawOriginal('amount')])->all(),
        );
    }

    public function test_cents_add_up_to_fully_paid_sales(): void
    {
        $customer = Customer::factory()->create();
        $first = $this->sale($customer, '2026-01-01', 57);
        $second = $this->sale($customer, '2026-01-02', 100_30, 100_01);

        $this->pay($customer, 0.86);

        foreach ([$first, $second] as $sale) {
            $this->assertSame(0, (int) $sale->fresh()->getRawOriginal('due_amount'));
            $this->assertSame('Paid', $sale->fresh()->payment_status);
        }
    }

    public function test_more_than_the_total_due_is_refused(): void
    {
        $customer = Customer::factory()->create();
        $sale = $this->sale($customer, '2026-01-01', 100_00);

        try {
            $this->pay($customer, 100.01);
            $this->fail('Expected the overpayment to be refused.');
        } catch (\InvalidArgumentException) {
            // expected
        }

        $this->assertSame(100.0, (float) $sale->fresh()->due_amount);
        $this->assertDatabaseCount('old_payments', 0);
        $this->assertDatabaseCount('sale_payments', 0);
    }

    public function test_screens_preview_pay_and_list(): void
    {
        $user = User::factory()->create();
        foreach (['access_old_payments', 'create_old_payments'] as $permission) {
            $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        }
        $customer = Customer::factory()->create();
        $sale = $this->sale($customer, '2026-01-01', 80_00);

        Livewire::actingAs($user)->test(OldPaymentForm::class)
            ->set('customer_id', (string) $customer->id)
            ->assertSee($sale->reference)
            ->call('payAll')
            ->assertSet('amount', '80.00')
            ->call('save')
            ->assertHasNoErrors();

        $oldPayment = OldPayment::sole();

        $this->actingAs($user)->get(route('old-payments.index'))->assertOk()->assertSee($oldPayment->reference);
        $this->actingAs($user)->get(route('old-payments.show', $oldPayment))->assertOk()->assertSee($sale->reference);
        $this->actingAs($user)->get(route('old-payments.create'))->assertOk();
        Livewire::actingAs($user)->test(OldPaymentIndex::class)->assertSee($customer->customer_name);
        Livewire::actingAs($user)->test(OldPaymentShow::class, ['oldPayment' => $oldPayment])->assertOk();
    }

    public function test_screens_need_permission(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)->test(OldPaymentForm::class)->assertForbidden();
        Livewire::actingAs($user)->test(OldPaymentIndex::class)->assertForbidden();
    }
}
