<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\OldPayment;
use App\Models\Sale;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Settles a client's old (unpaid or partially paid) sales with a single amount,
 * paying the oldest sale first. All arithmetic is done in cents.
 */
class OldPaymentService
{
    public function __construct(private readonly SaleService $sales) {}

    /**
     * The client's sales that still have something due, oldest first.
     *
     * @return Builder<Sale>
     */
    public function outstandingSales(int $customerId): Builder
    {
        return Sale::query()
            ->where('customer_id', $customerId)
            ->where('due_amount', '>', 0)
            ->orderBy('date')
            ->orderBy('id');
    }

    /**
     * How the given amount would be split, one row per outstanding sale.
     *
     * @param  Collection<int, Sale>  $sales  Ordered oldest first.
     * @return Collection<int, array{sale: Sale, due: int, paid: int, remaining: int}>
     */
    public function allocate(Collection $sales, int $amountCents): Collection
    {
        $rows = [];

        foreach ($sales as $key => $sale) {
            $due = (int) round((float) $sale->getRawOriginal('due_amount'));
            $paid = max(0, min($due, $amountCents));
            $amountCents -= $paid;

            $rows[$key] = ['sale' => $sale, 'due' => $due, 'paid' => $paid, 'remaining' => $due - $paid];
        }

        return collect($rows);
    }

    /**
     * Record the amount and pay the client's outstanding sales with it.
     *
     * @param  array{date: string, amount: float|int|string, payment_method: string, note?: string|null}  $data
     *
     * @throws InvalidArgumentException when the amount is not positive or exceeds the total due.
     */
    public function pay(Customer $customer, array $data): OldPayment
    {
        return DB::transaction(function () use ($customer, $data) {
            // Locked so two payments cannot settle the same balance twice.
            $sales = $this->outstandingSales($customer->id)->lockForUpdate()->get();

            $amountCents = (int) round((float) $data['amount'] * 100);
            $allocation = $this->allocate($sales, $amountCents);

            if ($amountCents <= 0) {
                throw new InvalidArgumentException(__('old_payments.amount_positive'));
            }

            if ($amountCents > $allocation->sum('due')) {
                throw new InvalidArgumentException(__('old_payments.amount_exceeds_due', [
                    'total' => format_currency($allocation->sum('due') / 100),
                ]));
            }

            $oldPayment = OldPayment::create([
                'customer_id' => $customer->id,
                'customer_name' => $customer->customer_name,
                'date' => $data['date'],
                'amount' => $amountCents,
                'payment_method' => $data['payment_method'],
                'note' => $data['note'] ?? null,
            ]);

            foreach ($allocation->where('paid', '>', 0) as $row) {
                $this->sales->addPayment([
                    'date' => $data['date'],
                    'reference' => $oldPayment->reference,
                    'amount' => $row['paid'] / 100,
                    'note' => $data['note'] ?? null,
                    'sale_id' => $row['sale']->id,
                    'payment_method' => $data['payment_method'],
                    'old_payment_id' => $oldPayment->id,
                ]);
            }

            return $oldPayment;
        });
    }

    /**
     * Headline figures for the list screen. Amounts are in major units.
     *
     * @return array{count: int, total: float, month: float}
     */
    public function summary(): array
    {
        return [
            'count' => OldPayment::query()->count(),
            'total' => (int) OldPayment::query()->sum('amount') / 100,
            'month' => (int) OldPayment::query()
                ->whereBetween('date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
                ->sum('amount') / 100,
        ];
    }

    /**
     * @return LengthAwarePaginator<int, OldPayment>
     */
    public function paginate(?string $search = null, int $perPage = 12): LengthAwarePaginator
    {
        return OldPayment::query()
            ->withCount('salePayments')
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('reference', 'like', '%'.$search.'%')
                    ->orWhere('customer_name', 'like', '%'.$search.'%');
            }))
            ->latest('id')
            ->paginate($perPage);
    }
}
