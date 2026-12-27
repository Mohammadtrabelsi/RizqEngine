<?php

namespace App\Livewire\OldPayments;

use App\Models\OldPayment;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class OldPaymentShow extends Component
{
    public OldPayment $oldPayment;

    public function mount(OldPayment $oldPayment): void
    {
        abort_if(Gate::denies('access_old_payments'), 403);

        $this->oldPayment = $oldPayment;
    }

    public function render()
    {
        return view('livewire.old-payments.old-payment-show', [
            'payments' => $this->oldPayment->salePayments()->with('sale')->orderBy('id')->get(),
        ])->layout('components.layouts.admin', ['title' => $this->oldPayment->reference]);
    }
}
