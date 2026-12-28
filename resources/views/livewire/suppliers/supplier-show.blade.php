{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page class="grid-cols-1">
        {{-- Page-level actions --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex min-w-0 items-center gap-3">
                @if ($supplier->getFirstMediaUrl('images'))
                    <img src="{{ $supplier->getFirstMediaUrl('images') }}" class="size-12 shrink-0 rounded-full border border-hairline object-cover" alt="">
                @endif
                <h2 class="m-0 font-display !text-xl font-bold">{{ $supplier->supplier_name }}</h2>
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                <a href="{{ route('suppliers.index') }}" class="btn btn-outline">
                    <i class="bi bi-arrow-left"></i> {{ __('supplier.back_to_list') }}
                </a>
                @can('edit_suppliers')
                    <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-secondary">
                        <i class="bi bi-pencil"></i> {{ __('supplier.edit_supplier') }}
                    </a>
                @endcan
                @can('create_purchases')
                    <a href="{{ route('purchases.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> {{ __('supplier.new_purchase') }}
                    </a>
                @endcan
            </div>
        </div>

        {{-- Account summary --}}
        <div class="grid gap-4 md:grid-cols-3">
            <x-kpi-card :label="__('supplier.total_ordered')" :value="format_currency($totals['total'])" />
            <x-kpi-card :label="__('supplier.total_paid')" :value="format_currency($totals['paid'])" />
            <x-kpi-card :label="__('supplier.amount_owed')" :value="format_currency($totals['due'])" :tone="$totals['due'] > 0 ? 'warn' : 'default'" />
        </div>

        <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-3">
            {{-- Profile --}}
            <x-report.panel :title="__('app.general_information')">
                <dl class="m-0 space-y-2 px-5 py-4 text-sm">
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('supplier.supplier_email') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $supplier->supplier_email }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('supplier.supplier_phone') }}</dt><dd class="m-0 min-w-0 break-words text-end font-mono">{{ $supplier->supplier_phone }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('supplier.whatsapp_number') }}</dt><dd class="m-0 min-w-0 break-words text-end font-mono">{{ $supplier->whatsapp_number ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('supplier.responsible_person') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $supplier->responsible_person ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('supplier.tax_identification_number') }}</dt><dd class="m-0 min-w-0 break-words text-end font-mono">{{ $supplier->tax_identification_number ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('supplier.iban') }}</dt><dd class="m-0 min-w-0 break-words text-end font-mono">{{ $supplier->iban ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('supplier.city') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $supplier->city }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('supplier.country') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $supplier->country }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('supplier.address') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $supplier->address }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('supplier.note') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $supplier->note ?: '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('supplier.document') }}</dt><dd class="m-0 min-w-0 break-words text-end">@if ($supplier->getFirstMediaUrl('documents'))<a href="{{ $supplier->getFirstMediaUrl('documents') }}" target="_blank">{{ $supplier->getFirstMedia('documents')->file_name }}</a>@else — @endif</dd></div>
                </dl>
            </x-report.panel>

            <div class="grid min-w-0 grid-cols-1 gap-4 xl:col-span-2">
                {{-- Orders --}}
                <x-report.panel :title="__('supplier.orders').' ('.$purchases->count().')'">
                    <div class="overflow-x-auto max-md:p-3">
                        <x-ui.view-toggle />
                        <div class="data-list" role="table">
                            <div class="dl-head" role="rowgroup">
                                <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">{{ __('purchase.reference') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('purchase.date') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('purchase.total') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('purchase.paid') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('purchase.due') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('purchase.status') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('purchase.payment_status') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('supplier.actions') }}</div>
                                </div>
                            </div>
                            <div class="dl-body" role="rowgroup">
                                @forelse ($purchases as $purchase)
                                    <div class="dl-row" wire:key="sup-purchase-{{ $purchase->id }}" role="row">
                                        <div class="dl-td font-mono font-semibold" data-label="{{ __('purchase.reference') }}" role="cell">{{ $purchase->reference }}</div>
                                        <div class="dl-td" data-label="{{ __('purchase.date') }}" role="cell">{{ $purchase->date }}</div>
                                        <div class="dl-td text-end font-mono" data-label="{{ __('purchase.total') }}" role="cell">{{ format_currency($purchase->total_amount) }}</div>
                                        <div class="dl-td text-end font-mono text-ok" data-label="{{ __('purchase.paid') }}" role="cell">{{ format_currency($purchase->paid_amount) }}</div>
                                        <div class="dl-td text-end font-mono {{ $purchase->due_amount > 0 ? 'text-danger' : '' }}" data-label="{{ __('purchase.due') }}" role="cell">{{ format_currency($purchase->due_amount) }}</div>
                                        <div class="dl-td" data-label="{{ __('purchase.status') }}" role="cell">@include('purchase.partials.status', ['data' => $purchase])</div>
                                        <div class="dl-td" data-label="{{ __('purchase.payment_status') }}" role="cell">@include('purchase.partials.payment-status', ['data' => $purchase])</div>
                                        <div class="dl-td text-end" data-label="{{ __('supplier.actions') }}" role="cell">
                                            <div class="inline-flex gap-2">
                                                @can('show_purchases')
                                                    <a href="{{ route('purchases.show', $purchase->id) }}" class="btn btn-outline btn-sm" title="{{ __('supplier.details') }}"><i class="bi bi-eye"></i></a>
                                                @endcan
                                                @can('access_purchase_payments')
                                                    <a href="{{ route('purchase-payments.index', $purchase->id) }}" class="btn btn-outline btn-sm" title="{{ __('supplier.show_payments') }}"><i class="bi bi-cash-coin"></i></a>
                                                    @if ($purchase->due_amount > 0)
                                                        <a href="{{ route('purchase-payments.create', $purchase->id) }}" class="btn btn-outline btn-sm" title="{{ __('supplier.add_payment') }}"><i class="bi bi-plus-circle"></i></a>
                                                    @endif
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('supplier.no_orders') }}</div></div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </x-report.panel>

                {{-- Payments --}}
                <x-report.panel :title="__('supplier.payments').' ('.$payments->count().')'">
                    <div class="overflow-x-auto max-md:p-3">
                        <x-ui.view-toggle />
                        <div class="data-list" role="table">
                            <div class="dl-head" role="rowgroup">
                                <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">{{ __('purchase.date') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('purchase.reference') }}</div>
                            <div class="dl-th" role="columnheader">{{ __('purchase.payment_method') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('purchase.amount') }}</div>
                                </div>
                            </div>
                            <div class="dl-body" role="rowgroup">
                                @forelse ($payments as $payment)
                                    <div class="dl-row" wire:key="sup-pay-{{ $payment->id }}" role="row">
                                        <div class="dl-td" data-label="{{ __('purchase.date') }}" role="cell">{{ $payment->date }}</div>
                                        <div class="dl-td font-mono font-semibold" data-label="{{ __('purchase.reference') }}" role="cell">{{ $payment->reference }}</div>
                                        <div class="dl-td" data-label="{{ __('purchase.payment_method') }}" role="cell">{{ $payment->payment_method ?: '—' }}</div>
                                        <div class="dl-td text-end font-mono text-ok" data-label="{{ __('purchase.amount') }}" role="cell">{{ format_currency($payment->amount) }}</div>
                                    </div>
                                @empty
                                    <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('supplier.no_payments') }}</div></div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </x-report.panel>
            </div>
        </div>
    </x-report.page>
</div>
