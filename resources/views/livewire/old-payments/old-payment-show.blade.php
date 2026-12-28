{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <div class="px-5 pb-12 pt-5 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <a href="{{ route('old-payments.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left rtl:rotate-180"></i> {{ __('old_payments.back') }}
            </a>
            @can('create_old_payments')
                <a href="{{ route('old-payments.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> {{ __('old_payments.new') }}
                </a>
            @endcan
        </div>

        <div class="grid gap-4 sm:grid-cols-3 mb-4">
            <x-kpi-card :label="__('old_payments.amount')" :value="format_currency($oldPayment->amount / 100)" />
            <x-kpi-card :label="__('old_payments.sales_paid')" :value="$payments->count()" />
            <x-kpi-card :label="__('old_payments.still_due')" :value="format_currency($payments->sum(fn ($payment) => $payment->sale->due_amount))" />
        </div>

        <x-ui.card class="mb-4 [&_h2]:!m-0 [&_h2]:!text-base" :title="$oldPayment->customer_name">
            <dl class="grid gap-4 sm:grid-cols-3 m-0 text-sm">
                <div>
                    <dt class="text-xs uppercase text-muted">{{ __('old_payments.reference') }}</dt>
                    <dd class="m-0 mt-1 font-mono font-semibold">{{ $oldPayment->reference }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-muted">{{ __('old_payments.date') }}</dt>
                    <dd class="m-0 mt-1 font-semibold">{{ $oldPayment->date->format('Y-m-d') }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase text-muted">{{ __('old_payments.payment_method') }}</dt>
                    <dd class="m-0 mt-1 font-semibold">{{ __(\App\Livewire\OldPayments\OldPaymentForm::PAYMENT_METHODS[$oldPayment->payment_method] ?? $oldPayment->payment_method) }}</dd>
                </div>
                @if($oldPayment->note)
                    <div class="sm:col-span-3">
                        <dt class="text-xs uppercase text-muted">{{ __('old_payments.note') }}</dt>
                        <dd class="m-0 mt-1">{{ $oldPayment->note }}</dd>
                    </div>
                @endif
            </dl>
        </x-ui.card>

        <x-ui.card class="[&_h2]:!m-0 [&_h2]:!text-base" :padding="false" :title="__('old_payments.sales_paid')">
            <div class="block w-full overflow-x-auto">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head border-b border-line text-xs font-semibold uppercase text-muted" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th text-start" role="columnheader">{{ __('old_payments.sale') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('old_payments.paid') }}</div>
                            <div class="dl-th text-end" role="columnheader">{{ __('old_payments.current_due') }}</div>
                        </div>
                    </div>
                    <div class="dl-body divide-y divide-line" role="rowgroup">
                        @forelse($payments as $payment)
                            <div class="dl-row hover:bg-surface-2" wire:key="payment-{{ $payment->id }}" role="row">
                                <div class="dl-td font-mono font-semibold" data-label="{{ __('old_payments.sale') }}" role="cell">
                                    @can('access_sale_payments')
                                        <a href="{{ route('sale-payments.index', $payment->sale_id) }}">{{ $payment->sale->reference }}</a>
                                    @else
                                        {{ $payment->sale->reference }}
                                    @endcan
                                </div>
                                <div class="dl-td text-end font-mono font-semibold text-tone-success" data-label="{{ __('old_payments.paid') }}" role="cell">{{ format_currency($payment->amount) }}</div>
                                <div class="dl-td text-end font-mono" data-label="{{ __('old_payments.current_due') }}" role="cell">
                                    @if($payment->sale->due_amount > 0)
                                        <span class="text-tone-danger">{{ format_currency($payment->sale->due_amount) }}</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-tone-success-soft px-2.5 py-0.5 text-xs font-semibold text-tone-success">{{ __('old_payments.settled') }}</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="dl-row" role="row"><div class="dl-td dl-full !py-10 text-center text-muted" role="cell">{{ __('old_payments.no_payments') }}</div></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </x-ui.card>
    </div>
</div>
