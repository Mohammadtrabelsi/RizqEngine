<div>
    <div class="row">
        <div class="col-12 col-md-6 mb-3">
            <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="{{ __('app.search') }}">
        </div>
    </div>
    <div class="d-flex justify-content-center mb-3">{{ $payments->links('pagination::bootstrap-5') }}</div>
    <x-ui.view-toggle />
    <div class="data-grid row">
        @forelse($payments as $payment)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4" wire:key="prp-{{ $payment->id }}">
                <div class="card h-100">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                        <h5 class="mb-0">{{ $payment->reference }}</h5>
                    </div>
                    <div class="flex-auto p-2">
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('purchase-returns.date') }}</span><span>{{ $payment->date }}</span></li>
                            <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('purchase-returns.amount') }}</span><span>{{ format_currency($payment->amount) }}</span></li>
                            <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('purchase-returns.payment_method') }}</span><span>{{ $payment->payment_method }}</span></li>
                        </ul>
                    </div>
                    <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 text-center">
                        <div class="flex w-full gap-2">
                            @can('access_purchase_return_payments')
                                <a href="{{ route('purchase-return-payments.edit', [$purchaseReturnId, $payment->id]) }}" class="btn btn-outline btn-sm flex-1"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="btn btn-outline-danger btn-sm flex-1" wire:click="delete({{ $payment->id }})" wire:confirm="{{ __('app.are_you_sure') }}"><i class="bi bi-trash"></i></button>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card"><div class="flex-auto p-2 text-center text-muted">{{ __('purchase-returns.no_payments_found') }}</div></div>
            </div>
        @endforelse
    </div>
    <div class="d-flex justify-content-center">{{ $payments->links('pagination::bootstrap-5') }}</div>
</div>
