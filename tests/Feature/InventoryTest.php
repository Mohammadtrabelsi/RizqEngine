<?php

namespace Tests\Feature;

use App\Enums\InventoryStatus;
use App\Livewire\Inventories\InventoryForm;
use App\Livewire\Inventories\InventoryIndex;
use App\Livewire\Inventories\InventoryShow;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\InventoryService;
use App\Services\StockService;
use App\Services\WarehouseStockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    private function userWith(array $permissions): User
    {
        $user = User::factory()->create();

        foreach ($permissions as $permission) {
            $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        }

        return $user;
    }

    private function service(): InventoryService
    {
        return app(InventoryService::class);
    }

    public function test_validation_applies_differences_and_leaves_uncounted_lines_alone(): void
    {
        $short = Product::factory()->create(['product_quantity' => 40]);
        $uncounted = Product::factory()->create(['product_quantity' => 25]);

        $inventory = $this->service()->create(null);
        $this->service()->count($inventory->lines()->where('product_id', $short->id)->first(), 3);
        $this->service()->validateInventory($inventory);

        // A count may take stock below the stock-out floor.
        $this->assertSame(3, $short->fresh()->product_quantity);
        $this->assertSame(25, $uncounted->fresh()->product_quantity);
        $this->assertSame(InventoryStatus::Validated, $inventory->fresh()->status);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $short->id,
            'type' => 'out',
            'quantity' => 37,
            'reference_type' => 'Inventory',
            'reference_id' => $inventory->id,
        ]);
    }

    public function test_movements_after_counting_are_preserved(): void
    {
        $product = Product::factory()->create(['product_quantity' => 50]);
        $inventory = $this->service()->create(null);
        $this->service()->count($inventory->lines()->first(), 48);

        app(StockService::class)->stockOut($product, 5);
        $this->service()->validateInventory($inventory);

        $this->assertSame(43, $product->fresh()->product_quantity);
    }

    public function test_default_warehouse_count_includes_unallocated_stock(): void
    {
        $default = Warehouse::factory()->create(['is_default' => true]);
        $other = Warehouse::factory()->create(['is_default' => false]);
        $product = Product::factory()->create(['product_quantity' => 100]);
        $warehouseStock = app(WarehouseStockService::class);
        $warehouseStock->increment($product, $other, 30);

        $inventory = $this->service()->create($default);
        $line = $inventory->lines()->first();
        $this->assertSame(70, $line->expected_quantity);

        $this->service()->count($line, 72);
        $this->service()->validateInventory($inventory);

        $this->assertSame(102, $product->fresh()->product_quantity);
        $this->assertSame(72, $warehouseStock->quantityFor($product, $default));
        $this->assertSame(30, $warehouseStock->quantityFor($product, $other));
    }

    public function test_secondary_warehouse_count_only_changes_that_warehouse(): void
    {
        Warehouse::factory()->create(['is_default' => true]);
        $other = Warehouse::factory()->create(['is_default' => false]);
        $product = Product::factory()->create(['product_quantity' => 100]);
        $warehouseStock = app(WarehouseStockService::class);
        $warehouseStock->increment($product, $other, 30);

        $inventory = $this->service()->create($other);
        $this->service()->count($inventory->lines()->first(), 20);
        $this->service()->validateInventory($inventory);

        $this->assertSame(90, $product->fresh()->product_quantity);
        $this->assertSame(20, $warehouseStock->quantityFor($product, $other));
    }

    public function test_a_closed_inventory_cannot_be_validated_again(): void
    {
        $product = Product::factory()->create(['product_quantity' => 50]);
        $inventory = $this->service()->create(null);
        $this->service()->count($inventory->lines()->first(), 45);
        $this->service()->validateInventory($inventory);

        try {
            $this->service()->validateInventory($inventory);
            $this->fail('Expected a DomainException.');
        } catch (\DomainException) {
            $this->assertSame(45, $product->fresh()->product_quantity);
        }
    }

    public function test_screens_create_count_and_validate(): void
    {
        $product = Product::factory()->create(['product_quantity' => 20]);
        $this->actingAs($this->userWith(['access_inventories', 'create_inventories', 'validate_inventories']));

        Livewire::test(InventoryForm::class)->call('save')->assertHasNoErrors();
        $inventory = Inventory::sole();

        Livewire::test(InventoryShow::class, ['inventory' => $inventory])
            ->call('count', $inventory->lines()->first()->id, '-1')
            ->assertHasErrors()
            ->call('count', $inventory->lines()->first()->id, '22')
            ->assertHasNoErrors()
            ->assertSee('+2')
            ->call('validateInventory')
            ->assertHasNoErrors();

        $this->assertSame(22, $product->fresh()->product_quantity);
        Livewire::test(InventoryIndex::class)->assertSee($inventory->reference);
        $this->get(route('inventories.show', $inventory))->assertOk();
        $this->get(route('inventories.index'))->assertOk();
        $this->get(route('inventories.create'))->assertOk();
    }

    public function test_validation_requires_its_own_permission(): void
    {
        Product::factory()->create(['product_quantity' => 20]);
        $inventory = $this->service()->create(null);
        $this->actingAs($this->userWith(['access_inventories', 'create_inventories']));

        Livewire::test(InventoryShow::class, ['inventory' => $inventory])
            ->call('validateInventory')
            ->assertForbidden();
    }
}
