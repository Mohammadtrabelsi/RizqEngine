<?php

namespace Database\Seeders\LeBonPlan;

use App\Models\Product;
use App\Models\Supplier;
use App\Support\Catalogue\ProductCategories;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Products of the "Etat de Stock Le Bon Plan" sheet, read from data/articles.csv.
 *
 * Requires SupplierSeeder. The sheet has no selling price, so the price is set
 * to the unit cost until the shop fills it in. Money columns hold centimes, so
 * millimes are rounded to two decimals.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ProductCategories::ensureExist();

        $suppliers = Supplier::all()->pluck('id', 'supplier_name');

        foreach (self::rows() as $row) {
            $cost = round((float) $row['prix_unitaire'], 2);

            // The code is derived from the sheet line, so re-running the seeder
            // does not duplicate products.
            $product = Product::firstOrCreate(
                ['product_code' => sprintf('19%05d', $row['ligne'])],
                [
                    'category_id' => $categories[ProductCategories::codeFor($row['designation']) ?? ProductCategories::TOOLS],
                    'supplier_id' => $suppliers[$row['fournisseur']] ?? null,
                    'product_name' => $row['designation'],
                    'product_barcode_symbology' => 'C128',
                    'product_quantity' => (int) round((float) $row['stock']),
                    'product_cost' => $cost,
                    'product_price' => $cost,
                    'product_unit' => 'PC',
                    'product_stock_alert' => 10,
                    'product_order_tax' => 0,
                    'product_tax_type' => 1,
                ]
            );

            // Existing products only get the name and supplier refreshed, so
            // their stock and prices are left as they are.
            if (! $product->wasRecentlyCreated) {
                $product->update([
                    'product_name' => $row['designation'],
                    'supplier_id' => $suppliers[$row['fournisseur']] ?? $product->supplier_id,
                ]);
            }
        }
    }

    /**
     * @return array<int, array{ligne: string, designation: string, stock: string, prix_unitaire: string, fournisseur: string}>
     */
    public static function rows(): array
    {
        $handle = fopen(__DIR__.'/data/articles.csv', 'r');

        if ($handle === false) {
            throw new RuntimeException('Cannot read the Le Bon Plan articles file.');
        }

        $header = fgetcsv($handle, escape: '');
        $rows = [];

        while (($line = fgetcsv($handle, escape: '')) !== false) {
            $rows[] = array_combine($header, $line);
        }

        fclose($handle);

        return $rows;
    }
}
