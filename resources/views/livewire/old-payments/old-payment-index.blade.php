{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="container-fluid">
        <div class="flex flex-wrap items-center justify-end gap-2 mb-4">
            @can('create_old_payments')
                <a href="{{ route('old-payments.create') }}" class="btn btn-primary">
                    {{ __('old_payments.new') }} <i class="bi bi-plus"></i>
                </a>
            @endcan
        </div>

        <div class="card border-0 shadow-sm">
            <div class="flex-auto p-2 block w-full overflow-x-auto">
                <input type="text" wire:model.live.debounce.300ms="search" class="form-control mb-3" placeholder="{{ __('old_payments.search') }}">
                <table class="w-full mb-4 text-slate-900 border-collapse [&_tbody_tr:hover]:bg-slate-50 [&_td]:px-3 [&_td]:py-2 [&_th]:px-3 [&_th]:py-2 align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('old_payments.reference') }}</th>
                            <th>{{ __('old_payments.date') }}</th>
                            <th>{{ __('old_payments.customer') }}</th>
                            <th>{{ __('old_payments.payment_method') }}</th>
                            <th class="text-end">{{ __('old_payments.sales_paid') }}</th>
                            <th class="text-end">{{ __('old_payments.amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($oldPayments as $oldPayment)
                            <tr wire:key="old-payment-{{ $oldPayment->id }}">
                                <td><a href="{{ route('old-payments.show', $oldPayment) }}">{{ $oldPayment->reference }}</a></td>
                                <td>{{ $oldPayment->date->format('Y-m-d') }}</td>
                                <td>{{ $oldPayment->customer_name }}</td>
                                <td>{{ $oldPayment->payment_method }}</td>
                                <td class="text-end">{{ $oldPayment->sale_payments_count }}</td>
                                <td class="text-end">{{ format_currency($oldPayment->amount / 100) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">{{ __('old_payments.none_found') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-3">{{ $oldPayments->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
