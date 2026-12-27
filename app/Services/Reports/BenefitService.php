<?php

namespace App\Services\Reports;

use App\Models\Expense;
use App\Models\FixedPayment;
use App\Models\Outing;
use App\Models\Sale;
use App\Models\SaleReturn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Computes the realised benefit (bénéfice) of a period.
 *
 * benefit = paid sales - sale returns - cost of goods sold - periodic charges
 *
 * - Only completed sales with nothing left to pay are counted. Unpaid and
 *   partially paid sales are left out entirely (revenue and cost) and reported
 *   separately so they can be followed up.
 * - Cost of goods uses the product's current cost, times the quantity.
 * - Periodic charges are the monthly fixed payments, expenses and outings.
 *   A fixed payment is dated by its due date, or by the first day of its
 *   budget month when it has none.
 *
 * Amounts are returned in the major currency unit.
 */
class BenefitService
{
    /**
     * @return array<string, float|int>
     */
    public function recap(string $startDate, string $endDate): array
    {
        $paid = $this->paidSales($startDate, $endDate);
        $incomplete = $this->incompleteSales($startDate, $endDate);
        $returns = $this->between(SaleReturn::completed(), $startDate, $endDate);

        $sales = (int) (clone $paid)->sum('total_amount') / 100;
        $saleReturns = (int) (clone $returns)->sum('total_amount') / 100;
        $netRevenue = $sales - $saleReturns;

        $costOfGoods = $this->cost('sale_details', 'sale_id', (clone $paid)->select('id'))
            - $this->cost('sale_return_details', 'sale_return_id', (clone $returns)->select('id'));
        $grossBenefit = $netRevenue - $costOfGoods;

        $fixedPayments = $this->fixedPayments($startDate, $endDate);
        $expenses = (int) $this->between(Expense::query(), $startDate, $endDate)->sum('amount') / 100;
        $outings = (float) Outing::query()
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', $endDate)
            ->get()
            ->sum(fn (Outing $outing) => $outing->total());
        $charges = $fixedPayments + $expenses + $outings;

        return [
            'sales_count' => (clone $paid)->count(),
            'sales' => $sales,
            'sale_returns' => $saleReturns,
            'net_revenue' => $netRevenue,
            'cost_of_goods' => $costOfGoods,
            'gross_benefit' => $grossBenefit,
            'fixed_payments' => $fixedPayments,
            'expenses' => $expenses,
            'outings' => $outings,
            'charges' => $charges,
            'benefit' => round($grossBenefit - $charges, 2),
            'incomplete_count' => (clone $incomplete)->count(),
            'incomplete_total' => (int) (clone $incomplete)->sum('total_amount') / 100,
            'incomplete_paid' => (int) (clone $incomplete)->sum('paid_amount') / 100,
            'incomplete_due' => (int) (clone $incomplete)->sum('due_amount') / 100,
        ];
    }

    /** Completed sales of the period that are fully paid. */
    public function paidSales(string $startDate, string $endDate): Builder
    {
        return $this->between(Sale::completed(), $startDate, $endDate)->where('due_amount', '<=', 0);
    }

    /** Completed sales of the period with an amount still due. */
    public function incompleteSales(string $startDate, string $endDate): Builder
    {
        return $this->between(Sale::completed(), $startDate, $endDate)->where('due_amount', '>', 0);
    }

    /** Cost of the goods on the detail lines of the given documents. */
    protected function cost(string $table, string $foreignKey, Builder $documentIds): float
    {
        return (int) DB::table($table)
            ->join('products', 'products.id', '=', "{$table}.product_id")
            ->whereIn("{$table}.{$foreignKey}", $documentIds)
            ->sum(DB::raw("{$table}.quantity * products.product_cost")) / 100;
    }

    protected function fixedPayments(string $startDate, string $endDate): float
    {
        $start = Carbon::parse($startDate)->toDateString();
        $end = Carbon::parse($endDate)->toDateString();

        return (float) FixedPayment::query()
            ->with('monthlyBudget')
            ->get()
            ->filter(function (FixedPayment $payment) use ($start, $end) {
                $date = ($payment->due_date ?? $payment->monthlyBudget->periodStart())->toDateString();

                return $date >= $start && $date <= $end;
            })
            ->sum(fn (FixedPayment $payment) => (float) $payment->amount);
    }

    protected function between(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->whereDate('date', '>=', $startDate)->whereDate('date', '<=', $endDate);
    }
}
