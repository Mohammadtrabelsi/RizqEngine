<?php

use App\Models\Category;
use App\Models\Product;
use App\Support\Catalogue\ProductCategories;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Move an existing catalogue onto the shop's categories and delete the old
     * ones. A fresh install has nothing to move: the seeders create them.
     */
    public function up(): void
    {
        if (! Category::query()->exists()) {
            return;
        }

        DB::transaction(function (): void {
            $ids = ProductCategories::ensureExist();

            Product::query()->without('media')->chunkById(200, function ($products) use ($ids): void {
                foreach ($products as $product) {
                    $code = null;

                    foreach ($product->getTranslations('product_name') ?: [$product->getRawOriginal('product_name')] as $name) {
                        $code ??= ProductCategories::codeFor((string) $name);
                    }

                    // Unrecognised names go to Tools, to be moved by hand.
                    // A query update leaves stock, prices and audit columns alone.
                    DB::table('products')
                        ->where('id', $product->id)
                        ->update(['category_id' => $ids[$code ?? ProductCategories::TOOLS]]);
                }
            });

            Category::query()->whereNotIn('id', array_values($ids))->get()->each->delete();
        });
    }

    /**
     * The old categories and assignments are not kept, so there is nothing to
     * restore.
     */
    public function down(): void {}
};
