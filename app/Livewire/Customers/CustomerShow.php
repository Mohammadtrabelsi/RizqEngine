<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use App\Models\SalePayment;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class CustomerShow extends Component
{
    public Customer $customer;

    public function mount(Customer $customer): void
    {
        abort_if(Gate::denies('show_customers'), 403);

        $this->customer = $customer;
    }

    public function render()
    {
        // Orders placed by this customer, most recent first, with their lines.
        $sales = $this->customer->sales()
            ->with(['saleDetails' => fn ($query) => $query->without('product')])
            ->latest()
            ->get();

        $payments = SalePayment::whereIn('sale_id', $sales->pluck('id'))
            ->latest()
            ->get();

        // Account totals across every order (accessors return real units).
        $totals = [
            'total' => $sales->sum(fn ($sale) => (float) $sale->total_amount),
            'paid' => $sales->sum(fn ($sale) => (float) $sale->paid_amount),
            'due' => $sales->sum(fn ($sale) => (float) $sale->due_amount),
        ];

        // Everything the customer bought, one row per product. Lines whose
        // product was since deleted are grouped by their recorded code.
        $products = $sales
            ->flatMap(fn ($sale) => $sale->saleDetails->map(fn ($line) => ['line' => $line, 'date' => $sale->date]))
            ->groupBy(fn ($row) => $row['line']->product_id ?? 'code:'.$row['line']->product_code)
            ->map(fn ($rows) => [
                'name' => $rows->first()['line']->product_name,
                'code' => $rows->first()['line']->product_code,
                'quantity' => $rows->sum(fn ($row) => $row['line']->quantity),
                'amount' => $rows->sum(fn ($row) => (float) $row['line']->sub_total),
                'last_date' => $rows->max('date'),
            ])
            ->sortByDesc('quantity')
            ->values();

        // Short profile: how often they buy and whether they have paid up.
        $unpaidCount = $sales->filter(fn ($sale) => $sale->due_amount > 0)->count();

        $profile = [
            'first_order' => $sales->min('date'),
            'last_order' => $sales->max('date'),
            'paid_orders' => $sales->count() - $unpaidCount,
            'unpaid_orders' => $unpaidCount,
            'top_product' => $products->first()['name'] ?? null,
        ];

        // Credit account (stored in cents => convert to the main unit).
        $credit = [
            'limit' => (int) $this->customer->credit_limit / 100,
            'balance' => (int) $this->customer->current_balance / 100,
            'available' => $this->customer->availableCredit() / 100,
            'allowed' => $this->customer->allowsCredit(),
            'over_limit' => $this->customer->isOverCreditLimit(),
        ];

        return view('livewire.customers.customer-show', compact('sales', 'payments', 'totals', 'credit', 'products', 'profile'))
            ->layout('components.layouts.admin', ['title' => __('customer.customer_details')]);
    }
}
