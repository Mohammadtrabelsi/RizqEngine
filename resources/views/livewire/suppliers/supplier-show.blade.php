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
                        <table class="report-table">
                            <thead>
                                <tr>
                            <th scope="col">{{ __('purchase.reference') }}</th>
                            <th scope="col">{{ __('purchase.date') }}</th>
                            <th scope="col" class="!text-end">{{ __('purchase.total') }}</th>
                            <th scope="col" class="!text-end">{{ __('purchase.paid') }}</th>
                            <th scope="col" class="!text-end">{{ __('purchase.due') }}</th>
                            <th scope="col">{{ __('purchase.status') }}</th>
                            <th scope="col">{{ __('purchase.payment_status') }}</th>
                            <th scope="col" class="!text-end">{{ __('supplier.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($purchases as $purchase)
                                    <tr wire:key="sup-purchase-{{ $purchase->id }}">
                                        <td class="font-mono font-semibold" data-label="{{ __('purchase.reference') }}">{{ $purchase->reference }}</td>
                                        <td data-label="{{ __('purchase.date') }}">{{ $purchase->date }}</td>
                                        <td class="text-end font-mono" data-label="{{ __('purchase.total') }}">{{ format_currency($purchase->total_amount) }}</td>
                                        <td class="text-end font-mono text-ok" data-label="{{ __('purchase.paid') }}">{{ format_currency($purchase->paid_amount) }}</td>
                                        <td class="text-end font-mono {{ $purchase->due_amount > 0 ? 'text-danger' : '' }}" data-label="{{ __('purchase.due') }}">{{ format_currency($purchase->due_amount) }}</td>
                                        <td data-label="{{ __('purchase.status') }}">@include('purchase.partials.status', ['data' => $purchase])</td>
                                        <td data-label="{{ __('purchase.payment_status') }}">@include('purchase.partials.payment-status', ['data' => $purchase])</td>
                                        <td class="text-end">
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
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="report-empty">{{ __('supplier.no_orders') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-report.panel>

                {{-- Payments --}}
                <x-report.panel :title="__('supplier.payments').' ('.$payments->count().')'">
                    <div class="overflow-x-auto max-md:p-3">
                        <table class="report-table">
                            <thead>
                                <tr>
                            <th scope="col">{{ __('purchase.date') }}</th>
                            <th scope="col">{{ __('purchase.reference') }}</th>
                            <th scope="col">{{ __('purchase.payment_method') }}</th>
                            <th scope="col" class="!text-end">{{ __('purchase.amount') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($payments as $payment)
                                    <tr wire:key="sup-pay-{{ $payment->id }}">
                                        <td data-label="{{ __('purchase.date') }}">{{ $payment->date }}</td>
                                        <td class="font-mono font-semibold" data-label="{{ __('purchase.reference') }}">{{ $payment->reference }}</td>
                                        <td data-label="{{ __('purchase.payment_method') }}">{{ $payment->payment_method ?: '—' }}</td>
                                        <td class="text-end font-mono text-ok" data-label="{{ __('purchase.amount') }}">{{ format_currency($payment->amount) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="report-empty">{{ __('supplier.no_payments') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-report.panel>
            </div>
        </div>
    </x-report.page>
</div>
