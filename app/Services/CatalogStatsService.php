<?php

namespace App\Services;

use App\Enums\StockStatus;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Product, supplier and customer statistics shown on the admin dashboard.
 *
 * Monetary columns are stored as integer cents; this service returns major units.
 * Ranges are inclusive [from, to] dates (Y-m-d).
 *
 * @phpstan-type Range array{0: string, 1: string}
 * @phpstan-type Ranking Collection<int, array{name: string, amount: float, count: int}>
 */
class CatalogStatsService
{
    /**
     * @return array{total: int, units: int, cost_value: float, retail_value: float, expired: int, expiring: int}
     */
    public function productSummary(): array
    {
        $stock = DB::table('products')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('COALESCE(SUM(product_quantity), 0) as units')
            ->selectRaw('COALESCE(SUM(CASE WHEN product_quantity > 0 THEN product_quantity * product_cost ELSE 0 END), 0) as cost_value')
            ->selectRaw('COALESCE(SUM(CASE WHEN product_quantity > 0 THEN product_quantity * product_price ELSE 0 END), 0) as retail_value')
            ->first();

        return [
            'total' => (int) $stock->total,
            'units' => (int) $stock->units,
            'cost_value' => (float) $stock->cost_value / 100,
            'retail_value' => (float) $stock->retail_value / 100,
            'expired' => Product::expired()->count(),
            'expiring' => Product::expiringSoon()->count(),
        ];
    }

    /**
     * Product count per stock status.
     *
     * @return array<string, int> keyed by StockStatus value
     */
    public function stockHealth(): array
    {
        $counts = [];
        foreach (StockStatus::cases() as $status) {
            $counts[$status->value] = Product::query()->stockStatus($status)->count();
        }

        return $counts;
    }

    /**
     * Best sellers by revenue over completed sales in the range.
     *
     * @param  Range  $range
     * @return Ranking
     */
    public function topProducts(array $range): Collection
    {
        $rows = DB::table('sale_details')
            ->join('sales', 'sales.id', '=', 'sale_details.sale_id')
            ->where('sales.status', 'Completed')
            ->whereDate('sales.date', '>=', $range[0])
            ->whereDate('sales.date', '<=', $range[1])
            ->groupBy('sale_details.product_id', 'sale_details.product_code')
            ->selectRaw('sale_details.product_id, MAX(sale_details.product_name) as name')
            ->selectRaw('SUM(sale_details.sub_total) as amount, SUM(sale_details.quantity) as count')
            ->orderByDesc('amount')
            ->limit(5)
            ->get();

        // Prefer the current (translated) product name over the line snapshot.
        $products = Product::query()->findMany($rows->pluck('product_id')->filter())->keyBy('id');

        return $rows->map(fn (object $row) => [
            'name' => (string) ($products->get($row->product_id)->product_name ?? $row->name),
            'amount' => (float) $row->amount / 100,
            'count' => (int) $row->count,
        ]);
    }

    /**
     * Categories holding the most stock value (at cost).
     *
     * @return Ranking
     */
    public function stockValueByCategory(): Collection
    {
        $rows = DB::table('products')
            ->where('product_quantity', '>', 0)
            ->groupBy('category_id')
            ->selectRaw('category_id, SUM(product_quantity * product_cost) as amount, COUNT(*) as count')
            ->orderByDesc('amount')
            ->limit(5)
            ->get();

        $categories = Category::query()->findMany($rows->pluck('category_id'))->keyBy('id');

        return $rows->map(fn (object $row) => [
            'name' => (string) ($categories->get($row->category_id)->category_name ?? '—'),
            'amount' => (float) $row->amount / 100,
            'count' => (int) $row->count,
        ]);
    }

    /**
     * @param  Range  $range
     * @return array{total: int, active: int, purchases_total: float, purchases_count: int}
     */
    public function supplierSummary(array $range): array
    {
        $purchases = $this->completedPurchases($range);

        return [
            'total' => Supplier::query()->count(),
            'active' => (clone $purchases)->distinct()->count('supplier_id'),
            'purchases_total' => (float) (clone $purchases)->sum('total_amount') / 100,
            'purchases_count' => (clone $purchases)->count(),
        ];
    }

    /**
     * @param  Range  $range
     * @return Ranking
     */
    public function topSuppliers(array $range): Collection
    {
        return $this->ranking($this->completedPurchases($range), 'supplier_id', 'supplier_name', 'total_amount');
    }

    /**
     * Suppliers we currently owe the most (all time).
     *
     * @return Ranking
     */
    public function supplierBalances(): Collection
    {
        return $this->ranking(Purchase::completed()->where('due_amount', '>', 0), 'supplier_id', 'supplier_name', 'due_amount');
    }

    /**
     * @param  Range  $range
     * @return array{total: int, new: int, active: int}
     */
    public function customerSummary(array $range): array
    {
        return [
            'total' => Customer::query()->count(),
            'new' => Customer::query()
                ->whereDate('created_at', '>=', $range[0])
                ->whereDate('created_at', '<=', $range[1])
                ->count(),
            'active' => $this->completedSales($range)->distinct()->count('customer_id'),
        ];
    }

    /**
     * @param  Range  $range
     * @return Ranking
     */
    public function topCustomers(array $range): Collection
    {
        return $this->ranking($this->completedSales($range), 'customer_id', 'customer_name', 'total_amount');
    }

    /**
     * Customers who currently owe us the most (all time).
     *
     * @return Ranking
     */
    public function customerBalances(): Collection
    {
        return $this->ranking(Sale::completed()->where('due_amount', '>', 0), 'customer_id', 'customer_name', 'due_amount');
    }

    /** @param  Range  $range */
    protected function completedPurchases(array $range)
    {
        return Purchase::completed()->whereDate('date', '>=', $range[0])->whereDate('date', '<=', $range[1]);
    }

    /** @param  Range  $range */
    protected function completedSales(array $range)
    {
        return Sale::completed()->whereDate('date', '>=', $range[0])->whereDate('date', '<=', $range[1]);
    }

    /**
     * Top five parties of a sales/purchases query by the sum of a cents column.
     *
     * @param  Builder<Sale>|Builder<Purchase>  $query
     * @return Ranking
     */
    protected function ranking($query, string $idColumn, string $nameColumn, string $amountColumn): Collection
    {
        return $query->toBase()
            ->groupBy($idColumn, $nameColumn)
            ->selectRaw("{$nameColumn} as name, SUM({$amountColumn}) as amount, COUNT(*) as count")
            ->orderByDesc('amount')
            ->limit(5)
            ->get()
            ->map(fn (object $row) => [
                'name' => (string) ($row->name ?: __('dash.walk_in')),
                'amount' => (float) $row->amount / 100,
                'count' => (int) $row->count,
            ]);
    }
}
