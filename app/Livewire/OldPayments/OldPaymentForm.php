<?php

namespace App\Livewire\OldPayments;

use App\Models\Customer;
use App\Services\OldPaymentService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;

class OldPaymentForm extends Component
{
    #[Url(as: 'customer')]
    public string $customer_id = '';

    public string $amount = '';

    public string $date = '';

    public string $payment_method = 'Cash';

    public string $note = '';

    public function mount(): void
    {
        abort_if(Gate::denies('create_old_payments'), 403);

        $this->date = now()->toDateString();
    }

    protected function rules(): array
    {
        return [
            'customer_id' => 'required|integer|exists:customers,id',
            'amount' => 'required|numeric|min:0.01|max:999999999',
            'date' => 'required|date',
            'payment_method' => 'required|in:Cash,Credit Card,Bank Transfer,Cheque,Other',
            'note' => 'nullable|string|max:1000',
        ];
    }

    public function payAll(OldPaymentService $oldPayments): void
    {
        $due = $oldPayments->outstandingSales((int) $this->customer_id)->get()
            ->sum(fn ($sale) => (int) $sale->getRawOriginal('due_amount'));

        $this->amount = number_format($due / 100, 2, '.', '');
    }

    public function save(OldPaymentService $oldPayments)
    {
        abort_if(Gate::denies('create_old_payments'), 403);

        $data = $this->validate();

        try {
            $oldPayment = $oldPayments->pay(Customer::findOrFail($this->customer_id), $data);
        } catch (\InvalidArgumentException $e) {
            $this->addError('amount', $e->getMessage());

            return null;
        }

        session()->flash('success', __('old_payments.created'));

        return redirect()->route('old-payments.show', $oldPayment);
    }

    public function render(OldPaymentService $oldPayments)
    {
        $sales = $this->customer_id !== ''
            ? $oldPayments->outstandingSales((int) $this->customer_id)->get()
            : collect();

        $allocation = $oldPayments->allocate($sales, (int) round((float) $this->amount * 100));

        return view('livewire.old-payments.old-payment-form', [
            // Only clients who actually owe something.
            'customers' => Customer::query()
                ->whereHas('sales', fn ($query) => $query->where('due_amount', '>', 0))
                ->orderBy('customer_name')
                ->get(['id', 'customer_name']),
            'allocation' => $allocation,
            'totalDue' => $allocation->sum('due') / 100,
        ])->layout('components.layouts.admin', ['title' => __('old_payments.new')]);
    }
}
