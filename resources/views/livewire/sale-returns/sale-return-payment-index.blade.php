<div class="grid min-w-0 grid-cols-1 gap-5">
    <input type="search" wire:model.live.debounce.300ms="search" class="report-input max-w-xl !bg-white" placeholder="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">

    <x-report.panel :title="__('sales.payments')" :paginator="$payments">
        <div class="overflow-x-auto">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>{{ __('sales.reference') }}</th>
                        <th>{{ __('sales.date') }}</th>
                        <th>{{ __('sales.method') }}</th>
                        <th class="!text-end">{{ __('sales.amount') }}</th>
                        <th class="!text-end"><span class="sr-only">{{ __('general.action') }}</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr wire:key="srp-{{ $payment->id }}">
                            <td class="font-mono font-semibold" data-label="{{ __('sales.reference') }}">{{ $payment->reference }}</td>
                            <td data-label="{{ __('sales.date') }}">{{ $payment->date }}</td>
                            <td data-label="{{ __('sales.method') }}">{{ $payment->payment_method }}</td>
                            <td class="!text-end font-mono font-semibold" data-label="{{ __('sales.amount') }}">{{ format_currency($payment->amount) }}</td>
                            <td class="!text-end" data-label="{{ __('general.action') }}">
                                @can('access_sale_return_payments')
                                    <div class="btn-group">
                                        <a href="{{ route('sale-return-payments.edit', [$saleReturnId, $payment->id]) }}" class="btn btn-secondary btn-sm" aria-label="{{ __('sales.edit_payment') }}"><i class="bi bi-pencil"></i></a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $payment->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                    </div>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="report-empty">{{ __('sales.no_payments_found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-report.panel>
</div>
