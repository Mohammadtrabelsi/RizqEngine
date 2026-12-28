<?php

namespace Tests\Feature;

use App\Livewire\ProductCart;
use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Supplier;
use App\Services\PurchaseService;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\SeedsStoreSettings;
use Tests\TestCase;

class CartUnitOnEditTest extends TestCase
{
    use RefreshDatabase, SeedsStoreSettings;

    protected function tearDown(): void
    {
        Cart::instance('purchase')->destroy();

        parent::tearDown();
    }

    public function test_quantity_can_be_changed_on_a_purchase_loaded_for_editing(): void
    {
        $this->seedStoreSettings();

        $category = Category::create(['category_code' => 'CAT', 'category_name' => 'Category']);
        $product = Product::create([
            'category_id' => $category->id,
            'product_name' => 'Widget',
            'product_code' => 'W-1',
            'product_quantity' => 20,
            'product_cost' => 10,
            'product_price' => 15,
            'product_unit' => 'PC',
            'product_stock_alert' => 10,
        ]);
        $supplier = Supplier::factory()->create();

        $purchase = Purchase::create([
            'date' => '2026-01-01',
            'supplier_id' => $supplier->id,
            'supplier_name' => $supplier->supplier_name,
            'tax_percentage' => 0,
            'discount_percentage' => 0,
            'shipping_amount' => 0,
            'total_amount' => 1000,
            'paid_amount' => 0,
            'due_amount' => 1000,
            'status' => 'Pending',
            'payment_status' => 'Unpaid',
            'payment_method' => 'Cash',
        ]);
        PurchaseDetail::create([
            'purchase_id' => $purchase->id,
            'product_id' => $product->id,
            'product_name' => 'Widget',
            'product_code' => 'W-1',
            'quantity' => 1,
            'price' => 1000,
            'unit_price' => 1000,
            'sub_total' => 1000,
            'product_discount_amount' => 0,
            'product_discount_type' => 'fixed',
            'product_tax_amount' => 0,
        ]);

        app(PurchaseService::class)->loadCart($purchase);
        $row = Cart::instance('purchase')->content()->first();

        Livewire::test(ProductCart::class, ['cartInstance' => 'purchase', 'data' => $purchase])
            ->set("quantity.{$product->id}", 3)
            ->call('updateQuantity', $row->rowId, $product->id)
            ->assertHasNoErrors();

        $line = Cart::instance('purchase')->content()->first();
        $this->assertEquals(3, $line->qty);
        $this->assertSame('PC', $line->options->unit);
    }
}
