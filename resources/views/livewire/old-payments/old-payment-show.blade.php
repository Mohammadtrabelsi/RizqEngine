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
                <table class="w-full border-collapse text-sm text-ink [&_td]:px-5 [&_td]:py-3 [&_th]:px-5 [&_th]:py-3 align-middle">
                    <thead class="border-b border-line text-xs font-semibold uppercase text-muted">
                        <tr>
                            <th class="text-start">{{ __('old_payments.sale') }}</th>
                            <th class="text-end">{{ __('old_payments.paid') }}</th>
                            <th class="text-end">{{ __('old_payments.current_due') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($payments as $payment)
                            <tr class="hover:bg-surface-2" wire:key="payment-{{ $payment->id }}">
                                <td class="font-mono font-semibold">
                                    @can('access_sale_payments')
                                        <a href="{{ route('sale-payments.index', $payment->sale_id) }}">{{ $payment->sale->reference }}</a>
                                    @else
                                        {{ $payment->sale->reference }}
                                    @endcan
                                </td>
                                <td class="text-end font-mono font-semibold text-tone-success">{{ format_currency($payment->amount) }}</td>
                                <td class="text-end font-mono">
                                    @if($payment->sale->due_amount > 0)
                                        <span class="text-tone-danger">{{ format_currency($payment->sale->due_amount) }}</span>
                                    @else
                                        <span class="inline-flex rounded-full bg-tone-success-soft px-2.5 py-0.5 text-xs font-semibold text-tone-success">{{ __('old_payments.settled') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="!py-10 text-center text-muted">{{ __('old_payments.no_payments') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>
    </div>
</div>
