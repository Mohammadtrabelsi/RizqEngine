<?php

namespace Tests\Feature;

use App\Livewire\Drivers\DriverImport;
use App\Livewire\IncompleteRecords\DataCheck;
use App\Livewire\IncompleteRecords\IncompleteRecordIndex;
use App\Livewire\Products\ProductIndex;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Services\DashboardService;
use App\Services\IncompleteRecordService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\Concerns\SeedsStoreSettings;
use Tests\TestCase;

class LowStockAlertAndIncompleteRecordsTest extends TestCase
{
    use RefreshDatabase;
    use SeedsStoreSettings;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedStoreSettings();
        $this->admin = User::factory()->create(['is_active' => 1]);
        $this->admin->assignRole(Role::findOrCreate('Admin', 'web'));

        foreach (['show_notifications', 'access_products', 'edit_products', 'edit_suppliers', 'edit_customers'] as $permission) {
            Permission::findOrCreate($permission, 'web');
            $this->admin->givePermissionTo($permission);
        }

        $this->actingAs($this->admin);
    }

    public function test_only_products_with_the_alert_switched_on_raise_low_stock_alerts(): void
    {
        $product = Product::factory()->create(['product_quantity' => 1, 'product_stock_alert' => 10]);
        $this->assertSame(1, app(DashboardService::class)->lowStockCount());

        Livewire::test(ProductIndex::class)->call('toggleStockAlert', $product->id);

        $this->assertFalse($product->fresh()->low_stock_alert_enabled);
        $this->assertSame(0, app(DashboardService::class)->lowStockCount());
        $this->assertSame(0, Product::needsStockAlert()->count());
    }

    public function test_an_incomplete_record_notifies_once_and_the_notice_goes_when_completed(): void
    {
        $supplier = Supplier::create(['supplier_name' => 'Ami']);
        $supplier->update(['supplier_phone' => '123']);

        $notice = $this->incompleteNotices()->sole();
        $this->assertSame(
            ['supplier_email', 'tax_identification_number', 'address', 'city', 'country'],
            $notice->data['missing']
        );

        $supplier->update([
            'supplier_email' => 'a@b.test', 'tax_identification_number' => 'T1',
            'address' => 'Street', 'city' => 'Sfax', 'country' => 'Tunisia',
        ]);

        $this->assertCount(0, $this->incompleteNotices());
    }

    public function test_tax_number_is_only_required_from_legal_entities(): void
    {
        $person = Customer::factory()->create(['client_type' => Customer::TYPE_PHYSICAL_PERSON, 'tax_identification_number' => null]);
        $company = Customer::factory()->create(['client_type' => Customer::TYPE_LEGAL_ENTITY, 'tax_identification_number' => null]);

        $this->assertSame([], $person->missingFields());
        $this->assertSame([$company->id], Customer::query()->incomplete()->pluck('id')->all());
    }

    public function test_the_list_shows_incomplete_records_to_admins_only(): void
    {
        Product::factory()->create(['product_name' => 'No price item', 'product_price' => 0]);
        Product::factory()->create(['product_name' => 'Full item']);
        Supplier::create(['supplier_name' => 'Bare supplier']);

        Livewire::test(IncompleteRecordIndex::class)
            ->assertSee('No price item')
            ->assertDontSee('Full item')
            ->call('show', 'suppliers')
            ->assertSee('Bare supplier');

        $this->get(route('incomplete-records.index'))->assertOk()->assertSee(__('completeness.title'));

        $this->actingAs(User::factory()->create(['is_active' => 1]))
            ->get(route('incomplete-records.index'))
            ->assertForbidden();
    }

    public function test_a_csv_import_sends_one_summary_instead_of_one_warning_per_row(): void
    {
        Permission::findOrCreate('create_drivers', 'web');
        $this->admin->givePermissionTo('create_drivers');

        Livewire::test(DriverImport::class)
            ->set('file', UploadedFile::fake()->createWithContent('drivers.csv', "name,phone,license_number\nSami,,\nAli,,\n"))
            ->call('parse')
            ->call('import');

        $notice = $this->incompleteNotices()->sole();
        $this->assertSame(['drivers' => 2], $notice->data['counts']);
    }

    public function test_the_command_reports_data_loaded_without_a_signed_in_user(): void
    {
        auth()->logout();
        Driver::create(['name' => 'Seeded']);
        $this->assertCount(0, $this->incompleteNotices());

        $this->artisan('data:check')->assertSuccessful();
        $this->artisan('data:check')->assertSuccessful();

        $notice = $this->incompleteNotices()->sole();
        $this->assertArrayHasKey('drivers', $notice->data['counts']);
        $this->assertSame(__('completeness.system'), $notice->data['actor']);
    }

    public function test_the_check_can_be_run_on_demand(): void
    {
        Driver::create(['name' => 'Seeded']);

        Livewire::test(DataCheck::class)
            ->call('run')
            ->assertDispatched('data-checked')
            ->assertSee(__('completeness.types.drivers'));
    }

    public function test_every_checked_model_can_be_queried_and_opened(): void
    {
        foreach (IncompleteRecordService::TYPES as $type => $definition) {
            $definition['model']::query()->incomplete()->count();
            $this->assertTrue(Route::has($definition['route']), $definition['route']);
            $this->assertNotSame('completeness.types.'.$type, __('completeness.types.'.$type));

            foreach (array_keys($definition['model']::completenessRules()) as $column) {
                $this->assertNotSame('completeness.fields.'.$column, __('completeness.fields.'.$column));
            }

            Livewire::withQueryParams(['type' => $type])->test(IncompleteRecordIndex::class)->assertOk();
        }
    }

    private function incompleteNotices()
    {
        return $this->admin->notifications()->get()->where('data.category', 'incomplete')->values();
    }
}
