<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Support\Catalogue\ProductCategories;
use Database\Seeders\LeBonPlan\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCategoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_stock_sheet_product_is_recognised(): void
    {
        $unknown = array_filter(
            array_column(ProductSeeder::rows(), 'designation'),
            fn (string $name): bool => ProductCategories::codeFor($name) === null
        );

        $this->assertSame([], array_values($unknown));
    }

    public function test_migration_moves_products_and_deletes_old_categories(): void
    {
        $old = Category::create(['category_code' => 'OLD', 'category_name' => 'Old']);
        $product = Product::factory()->create(['category_id' => $old->id, 'product_name' => 'colle pvc']);

        (require database_path('migrations/2026_12_29_000000_replace_product_categories.php'))->up();

        $this->assertDatabaseMissing('categories', ['id' => $old->id]);
        $this->assertSame(count(ProductCategories::ALL), Category::count());
        $this->assertSame(ProductCategories::GLUE, $product->fresh()->category->category_code);
    }
}
