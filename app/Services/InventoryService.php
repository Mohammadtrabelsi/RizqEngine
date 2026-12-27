<?php

namespace App\Services;

use App\Enums\InventoryStatus;
use App\Models\Inventory;
use App\Models\InventoryLine;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * Owns physical stock counts (inventaires).
 *
 * The expected quantity of a line is re-read at the moment its count is entered,
 * and validation applies the difference (counted − expected) to the stock as it
 * is then. Sales or receipts made between counting and validating are therefore
 * preserved.
 *
 * A count records what is physically on the shelf, so unlike a stock-out it may
 * take a product below {@see StockService::MINIMUM_STOCK}.
 */
class InventoryService
{
    public function __construct(private readonly WarehouseStockService $warehouseStock) {}

    /**
     * @param  array{status?: string, warehouse_id?: int|string, date_from?: string, date_to?: string}  $filters
     */
    public function paginate(?string $search = null, array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return Inventory::query()
            ->with(['warehouse', 'category'])
            ->withCount([
                'lines',
                'lines as counted_lines_count' => fn ($query) => $query->whereNotNull('counted_quantity'),
            ])
            ->when($search, fn ($query) => $query->where('reference', 'like', '%'.$search.'%'))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['warehouse_id'] ?? null, fn ($query, $id) => $query->where('warehouse_id', $id))
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->whereDate('date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->whereDate('date', '<=', $date))
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    /**
     * Open a draft count with one line per product in scope.
     *
     * @throws \InvalidArgumentException when no product is in scope.
     */
    public function create(?Warehouse $warehouse, ?int $categoryId = null, ?string $date = null, ?string $note = null): Inventory
    {
        return DB::transaction(function () use ($warehouse, $categoryId, $date, $note) {
            $products = Product::query()
                ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId));

            if (! (clone $products)->exists()) {
                throw new \InvalidArgumentException(__('inventories.no_products_in_scope'));
            }

            $inventory = Inventory::create([
                'reference' => make_reference_id('INV', (int) Inventory::max('id') + 1),
                'warehouse_id' => $warehouse?->id,
                'category_id' => $categoryId,
                'date' => $date ?? now()->toDateString(),
                'status' => InventoryStatus::Draft,
                'note' => $note,
            ]);

            $products->select(['id', 'product_quantity'])->chunkById(500, function ($chunk) use ($inventory, $warehouse) {
                $expected = $this->expectedQuantities($chunk->pluck('product_quantity', 'id')->all(), $warehouse);
                $now = now();

                InventoryLine::insert($chunk->map(fn (Product $product) => [
                    'inventory_id' => $inventory->id,
                    'product_id' => $product->id,
                    'expected_quantity' => $expected[$product->id],
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all());
            });

            return $inventory;
        });
    }

    /**
     * Record (or clear, with null) the counted quantity of a line.
     */
    public function count(InventoryLine $line, ?int $quantity): InventoryLine
    {
        if ($quantity !== null && $quantity < 0) {
            throw new \InvalidArgumentException('A counted quantity cannot be negative.');
        }

        return DB::transaction(function () use ($line, $quantity) {
            $inventory = $this->lockedDraft($line->inventory_id);
            $product = Product::findOrFail($line->product_id);

            $expected = $this->expectedQuantities(
                [$product->id => $product->product_quantity],
                $inventory->warehouse,
            );

            $line->update([
                'counted_quantity' => $quantity,
                'expected_quantity' => $expected[$product->id],
            ]);

            return $line;
        });
    }

    /**
     * Apply the differences of every counted line to stock and close the count.
     * Lines left uncounted are not touched.
     *
     * @throws \DomainException when the count is not a draft or nothing was counted.
     */
    public function validateInventory(Inventory $inventory): Inventory
    {
        return DB::transaction(function () use ($inventory) {
            $inventory = $this->lockedDraft($inventory->id);
            $counted = $inventory->lines()->whereNotNull('counted_quantity');

            if (! (clone $counted)->exists()) {
                throw new \DomainException(__('inventories.nothing_counted'));
            }

            $counted->chunkById(200, function ($lines) use ($inventory) {
                foreach ($lines as $line) {
                    $this->applyLine($inventory, $line);
                }
            });

            $inventory->update([
                'status' => InventoryStatus::Validated,
                'validated_at' => now(),
            ]);

            return $inventory;
        });
    }

    public function cancel(Inventory $inventory): Inventory
    {
        return DB::transaction(function () use ($inventory) {
            $inventory = $this->lockedDraft($inventory->id);
            $inventory->update(['status' => InventoryStatus::Cancelled]);

            return $inventory;
        });
    }

    private function lockedDraft(int $id): Inventory
    {
        $inventory = Inventory::lockForUpdate()->findOrFail($id);

        if (! $inventory->isDraft()) {
            throw new \DomainException(__('inventories.not_draft'));
        }

        return $inventory;
    }

    /**
     * What the system believes is on hand in the counted scope.
     *
     * Stock that predates warehouse tracking is in the global quantity but in no
     * warehouse row; it is deemed to sit in the default warehouse, where
     * incoming stock lands.
     *
     * @param  array<int, int>  $globalQuantities  product id => global quantity
     * @return array<int, int>
     */
    private function expectedQuantities(array $globalQuantities, ?Warehouse $warehouse): array
    {
        if ($warehouse === null) {
            return array_map('intval', $globalQuantities);
        }

        $rows = DB::table('product_warehouse')
            ->whereIn('product_id', array_keys($globalQuantities))
            ->get(['product_id', 'warehouse_id', 'quantity'])
            ->groupBy('product_id');

        $expected = [];

        foreach ($globalQuantities as $productId => $global) {
            $productRows = $rows->get($productId, collect());
            $quantity = (int) $productRows->where('warehouse_id', $warehouse->id)->sum('quantity');

            if ($warehouse->is_default) {
                $quantity += max(0, (int) $global - (int) $productRows->sum('quantity'));
            }

            $expected[$productId] = $quantity;
        }

        return $expected;
    }

    private function applyLine(Inventory $inventory, InventoryLine $line): void
    {
        $difference = $line->difference();

        if ($difference === 0) {
            return;
        }

        $product = Product::lockForUpdate()->findOrFail($line->product_id);
        $warehouse = $inventory->warehouse;
        // Read before the global quantity changes, as it includes unallocated stock.
        $onHand = $this->expectedQuantities([$product->id => $product->product_quantity], $warehouse)[$product->id];
        $newGlobal = max(0, $product->product_quantity + $difference);

        StockMovementContext::set(null, 'Inventory', $inventory->id, $inventory->reference);
        $product->update(['product_quantity' => $newGlobal]);

        if ($warehouse !== null) {
            DB::table('product_warehouse')->updateOrInsert(
                ['product_id' => $product->id, 'warehouse_id' => $warehouse->id],
                ['quantity' => max(0, $onHand + $difference), 'created_at' => now(), 'updated_at' => now()],
            );
        } elseif ($difference > 0) {
            $this->warehouseStock->receive($product, $difference);
        } else {
            // Only take out of the warehouses what no longer fits in the total.
            $excess = (int) DB::table('product_warehouse')->where('product_id', $product->id)->sum('quantity') - $newGlobal;

            if ($excess > 0) {
                $this->warehouseStock->release($product, $excess);
            }
        }
    }
}
