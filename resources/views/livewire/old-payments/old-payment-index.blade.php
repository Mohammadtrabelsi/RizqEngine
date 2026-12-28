{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-3 mb-4">
            <x-kpi-card :label="__('old_payments.total_collected')" :value="format_currency($summary['total'])" />
            <x-kpi-card :label="__('old_payments.this_month')" :value="format_currency($summary['month'])" />
            <x-kpi-card :label="__('old_payments.payments_count')" :value="$summary['count']" />
        </div>

        <x-ui.card :padding="false">
            <x-slot:header>
                <label class="relative min-w-0 flex-1 basis-56">
                    <span class="sr-only">{{ __('old_payments.search') }}</span>
                    <i class="bi bi-search absolute start-3 top-1/2 -translate-y-1/2 text-muted" aria-hidden="true"></i>
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('old_payments.search') }}"
                           class="h-11 w-full rounded-control border border-line-2 bg-surface ps-9 pe-3 text-sm text-ink placeholder:text-muted">
                </label>
                @can('create_old_payments')
                    <a href="{{ route('old-payments.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> {{ __('old_payments.new') }}
                    </a>
                @endcan
            </x-slot:header>

            <div class="block w-full overflow-x-auto">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head border-b border-line text-xs font-semibold uppercase text-muted" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th text-start" role="columnheader">{{ __('old_payments.reference') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('old_payments.customer') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('old_payments.date') }}</div>
                            <div class="dl-th text-start" role="columnheader">{{ __('old_payments.payment_method') }}</div>
                            <div class="dl-th text-center" role="columnheader">{{ __('old_payments.sales_paid') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('old_payments.amount') }}</div>
                        </div>
                    </div>
                    <div class="dl-body divide-y divide-line" role="rowgroup">
                        @forelse($oldPayments as $oldPayment)
                            <div class="dl-row hover:bg-surface-2" wire:key="old-payment-{{ $oldPayment->id }}" role="row">
                                <div class="dl-td font-mono font-semibold whitespace-nowrap" data-label="{{ __('old_payments.reference') }}" role="cell">
                                    <a href="{{ route('old-payments.show', $oldPayment) }}">{{ $oldPayment->reference }}</a>
                                </div>
                                <div class="dl-td font-medium" data-label="{{ __('old_payments.customer') }}" role="cell">{{ $oldPayment->customer_name }}</div>
                                <div class="dl-td whitespace-nowrap text-muted" data-label="{{ __('old_payments.date') }}" role="cell">{{ $oldPayment->date->format('Y-m-d') }}</div>
                                <div class="dl-td" data-label="{{ __('old_payments.payment_method') }}" role="cell">
                                    <span class="inline-flex rounded-full bg-brand-soft px-2.5 py-0.5 text-xs font-semibold text-brand-text whitespace-nowrap">
                                        {{ __(\App\Livewire\OldPayments\OldPaymentForm::PAYMENT_METHODS[$oldPayment->payment_method] ?? $oldPayment->payment_method) }}
                                    </span>
                                </div>
                                <div class="dl-td text-center" data-label="{{ __('old_payments.sales_paid') }}" role="cell">{{ $oldPayment->sale_payments_count }}</div>
                                <div class="dl-td text-end font-mono font-semibold whitespace-nowrap" data-label="{{ __('old_payments.amount') }}" role="cell">{{ format_currency($oldPayment->amount / 100) }}</div>
                            </div>
                        @empty
                            <div class="dl-row" role="row">
                                <div class="dl-td dl-full !py-12 text-center text-muted" role="cell">
                                    <i class="bi bi-cash-coin block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('old_payments.none_found') }}
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-ui.card>

        <div class="d-flex justify-content-center mt-3">{{ $oldPayments->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
