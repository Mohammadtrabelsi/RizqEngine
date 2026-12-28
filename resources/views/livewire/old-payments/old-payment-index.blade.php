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
                <table class="w-full border-collapse text-sm text-ink [&_td]:px-5 [&_td]:py-3 [&_th]:px-5 [&_th]:py-3 align-middle">
                    <thead class="border-b border-line text-xs font-semibold uppercase text-muted">
                        <tr>
                            <th class="text-start">{{ __('old_payments.reference') }}</th>
                            <th class="text-start">{{ __('old_payments.customer') }}</th>
                            <th class="text-start">{{ __('old_payments.date') }}</th>
                            <th class="text-start">{{ __('old_payments.payment_method') }}</th>
                            <th class="text-center">{{ __('old_payments.sales_paid') }}</th>
                            <th class="text-end">{{ __('old_payments.amount') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($oldPayments as $oldPayment)
                            <tr class="hover:bg-surface-2" wire:key="old-payment-{{ $oldPayment->id }}">
                                <td class="font-mono font-semibold whitespace-nowrap">
                                    <a href="{{ route('old-payments.show', $oldPayment) }}">{{ $oldPayment->reference }}</a>
                                </td>
                                <td class="font-medium">{{ $oldPayment->customer_name }}</td>
                                <td class="whitespace-nowrap text-muted">{{ $oldPayment->date->format('Y-m-d') }}</td>
                                <td>
                                    <span class="inline-flex rounded-full bg-brand-soft px-2.5 py-0.5 text-xs font-semibold text-brand-text whitespace-nowrap">
                                        {{ __(\App\Livewire\OldPayments\OldPaymentForm::PAYMENT_METHODS[$oldPayment->payment_method] ?? $oldPayment->payment_method) }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $oldPayment->sale_payments_count }}</td>
                                <td class="text-end font-mono font-semibold whitespace-nowrap">{{ format_currency($oldPayment->amount / 100) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="!py-12 text-center text-muted">
                                    <i class="bi bi-cash-coin block text-3xl mb-2" aria-hidden="true"></i>
                                    {{ __('old_payments.none_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        <div class="d-flex justify-content-center mt-3">{{ $oldPayments->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
