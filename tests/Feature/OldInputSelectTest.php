<?php

namespace Tests\Feature;

use App\Livewire\Adjustment\ProductTable;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\Concerns\SeedsStoreSettings;
use Tests\TestCase;

class OldInputSelectTest extends TestCase
{
    use RefreshDatabase;
    use SeedsStoreSettings;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seedStoreSettings();
    }

    public function test_product_form_keeps_selected_options_after_failed_validation(): void
    {
        Permission::findOrCreate('create_products', 'web');
        $user = User::factory()->create();
        $user->givePermissionTo('create_products');

        $this->actingAs($user)
            ->withSession(['_old_input' => ['product_barcode_symbology' => 'C39', 'product_tax_type' => '2']])
            ->get(route('products.create'))
            ->assertOk()
            ->assertSee('value="C39" selected', false)
            ->assertSee('value="2" selected', false)
            ->assertDontSee('value="EAN13" selected', false);
    }

    public function test_adjustment_rows_are_restored_after_failed_validation(): void
    {
        Permission::findOrCreate('create_adjustments', 'web');
        $user = User::factory()->create();
        $user->givePermissionTo('create_adjustments');
        $product = Product::factory()->create();

        $this->actingAs($user)
            ->withSession(['_old_input' => [
                'product_ids' => [$product->id],
                'quantities' => [4],
                'types' => ['sub'],
            ]])
            ->get(route('adjustments.create'))
            ->assertOk()
            ->assertSee('value="sub" selected', false)
            ->assertSee('value="4"', false);
    }

    public function test_adjustment_does_not_add_the_same_product_twice(): void
    {
        $product = Product::factory()->create();

        Livewire::test(ProductTable::class)
            ->call('productSelected', $product->toArray())
            ->call('productSelected', $product->toArray())
            ->assertCount('products', 1);
    }
}
