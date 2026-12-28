<div class="grid min-w-0 grid-cols-1 gap-5">
    <input type="search" wire:model.live.debounce.300ms="search" class="report-input max-w-xl !bg-white" placeholder="{{ __('app.search') }}" aria-label="{{ __('app.search') }}">

    <x-report.panel :title="__('sales.payments')" :paginator="$payments">
        <div class="overflow-x-auto">
            <x-ui.view-toggle />
            <div class="data-list" role="table">
                <div class="dl-head" role="rowgroup">
                    <div class="dl-row" role="row">
                        <div class="dl-th" role="columnheader">{{ __('sales.reference') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('sales.date') }}</div>
                        <div class="dl-th" role="columnheader">{{ __('sales.method') }}</div>
                        <div class="dl-th !text-end" role="columnheader">{{ __('sales.amount') }}</div>
                        <div class="dl-th !text-end" role="columnheader"><span class="sr-only">{{ __('general.action') }}</span></div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @forelse($payments as $payment)
                        <div class="dl-row" wire:key="srp-{{ $payment->id }}" role="row">
                            <div class="dl-td font-mono font-semibold" data-label="{{ __('sales.reference') }}" role="cell">{{ $payment->reference }}</div>
                            <div class="dl-td" data-label="{{ __('sales.date') }}" role="cell">{{ $payment->date }}</div>
                            <div class="dl-td" data-label="{{ __('sales.method') }}" role="cell">{{ $payment->payment_method }}</div>
                            <div class="dl-td !text-end font-mono font-semibold" data-label="{{ __('sales.amount') }}" role="cell">{{ format_currency($payment->amount) }}</div>
                            <div class="dl-td !text-end" data-label="{{ __('general.action') }}" role="cell">
                                @can('access_sale_return_payments')
                                    <div class="btn-group">
                                        <a href="{{ route('sale-return-payments.edit', [$saleReturnId, $payment->id]) }}" class="btn btn-outline btn-sm" aria-label="{{ __('sales.edit_payment') }}"><i class="bi bi-pencil"></i></a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" wire:click="delete({{ $payment->id }})" wire:confirm="{{ __('app.are_you_sure') }}" aria-label="{{ __('app.delete') }}"><i class="bi bi-trash"></i></button>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    @empty
                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('sales.no_payments_found') }}</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </x-report.panel>
</div>
