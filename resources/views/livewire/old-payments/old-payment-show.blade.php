{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="container-fluid">
        <div class="card border-0 shadow-sm">
            <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                {{ $oldPayment->customer_name }} &mdash; {{ $oldPayment->date->format('Y-m-d') }} &mdash;
                {{ format_currency($oldPayment->amount / 100) }} ({{ $oldPayment->payment_method }})
                @if($oldPayment->note) <div class="text-sm font-normal text-muted">{{ $oldPayment->note }}</div> @endif
            </div>
            <div class="flex-auto p-2 block w-full overflow-x-auto">
                <table class="w-full mb-4 text-slate-900 border-collapse [&_tbody_tr:hover]:bg-slate-50 [&_td]:px-3 [&_td]:py-2 [&_th]:px-3 [&_th]:py-2 align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('old_payments.sale') }}</th>
                            <th class="text-end">{{ __('old_payments.paid') }}</th>
                            <th class="text-end">{{ __('old_payments.current_due') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr wire:key="payment-{{ $payment->id }}">
                                <td>
                                    @can('access_sale_payments')
                                        <a href="{{ route('sale-payments.index', $payment->sale_id) }}">{{ $payment->sale->reference }}</a>
                                    @else
                                        {{ $payment->sale->reference }}
                                    @endcan
                                </td>
                                <td class="text-end">{{ format_currency($payment->amount) }}</td>
                                <td class="text-end">{{ format_currency($payment->sale->due_amount) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">{{ __('old_payments.no_payments') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
