<?php

namespace App\Livewire\OldPayments;

use App\Services\OldPaymentService;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class OldPaymentIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Url(as: 'q')]
    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render(OldPaymentService $oldPayments)
    {
        abort_if(Gate::denies('access_old_payments'), 403);

        return view('livewire.old-payments.old-payment-index', [
            'oldPayments' => $oldPayments->paginate($this->search),
            'summary' => $oldPayments->summary(),
        ])->layout('components.layouts.admin', ['title' => __('old_payments.old_payments')]);
    }
}
