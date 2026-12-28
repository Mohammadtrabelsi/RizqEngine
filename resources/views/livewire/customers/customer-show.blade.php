{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
    <x-report.page class="grid-cols-1">
        {{-- Page-level actions --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex min-w-0 items-center gap-3">
                @if ($customer->getFirstMediaUrl('images'))
                    <img src="{{ $customer->getFirstMediaUrl('images') }}" class="size-12 shrink-0 rounded-full border border-hairline object-cover" alt="">
                @else
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-accent-light font-display text-xl font-bold text-accent" aria-hidden="true">{{ mb_strtoupper(mb_substr($customer->customer_name, 0, 1)) }}</span>
                @endif
                <div class="min-w-0">
                    <h2 class="m-0 font-display !text-xl font-bold">{{ $customer->customer_name }}</h2>
                    <div class="text-sm text-body">
                        {{ __('customer.'.($customer->client_type ?: 'physical_person')) }}
                        @if ($customer->city) · {{ $customer->city }} @endif
                        @if ($profile['first_order']) · {{ __('customer.customer_since', ['date' => $profile['first_order']]) }} @endif
                    </div>
                </div>
                @if ($sales->isEmpty())
                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-surface-2 text-ink">{{ __('customer.no_orders') }}</span>
                @elseif ($profile['unpaid_orders'] === 0)
                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-emerald-100 text-emerald-700">{{ __('customer.payment_completed') }}</span>
                @else
                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-red-100 text-red-700">{{ __('customer.payment_not_completed') }}: {{ format_currency($totals['due']) }}</span>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                <a href="{{ route('customers.index') }}" class="btn btn-outline">
                    <i class="bi bi-arrow-left"></i> {{ __('customer.back_to_list') }}
                </a>
                @can('edit_customers')
                    <a href="{{ route('customers.prices', $customer->id) }}" class="btn btn-outline">
                        <i class="bi bi-tags"></i> {{ __('customer.price_list') }}
                    </a>
                    <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-secondary">
                        <i class="bi bi-pencil"></i> {{ __('customer.edit') }}
                    </a>
                @endcan
                @can('create_old_payments')
                    @if ($totals['due'] > 0)
                        <a href="{{ route('old-payments.create', ['customer' => $customer->id]) }}" class="btn btn-secondary">
                            <i class="bi bi-cash-coin"></i> {{ __('old_payments.new') }}
                        </a>
                    @endif
                @endcan
                @can('create_sales')
                    <a href="{{ route('sales.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> {{ __('customer.new_sale') }}
                    </a>
                @endcan
            </div>
        </div>

        {{-- Account summary --}}
        <div class="grid gap-4 md:grid-cols-3">
            <x-kpi-card :label="__('customer.total_ordered')" :value="format_currency($totals['total'])" />
            <x-kpi-card :label="__('customer.total_paid')" :value="format_currency($totals['paid'])" />
            <x-kpi-card :label="__('customer.total_due')" :value="format_currency($totals['due'])" :tone="$totals['due'] > 0 ? 'warn' : 'default'" />
        </div>

        {{-- Buying habits --}}
        <x-report.panel>
            <dl class="m-0 grid grid-cols-2 gap-4 px-5 py-4 md:grid-cols-4">
                <div><dt class="text-sm font-normal text-body">{{ __('customer.paid_orders') }}</dt><dd class="m-0 break-words font-semibold">{{ $profile['paid_orders'] }} / {{ $sales->count() }}</dd></div>
                <div><dt class="text-sm font-normal text-body">{{ __('customer.unpaid_orders') }}</dt><dd class="m-0 break-words font-semibold">{{ $profile['unpaid_orders'] }}</dd></div>
                <div><dt class="text-sm font-normal text-body">{{ __('customer.last_order') }}</dt><dd class="m-0 break-words font-semibold">{{ $profile['last_order'] ?? '—' }}</dd></div>
                <div><dt class="text-sm font-normal text-body">{{ __('customer.top_product') }}</dt><dd class="m-0 break-words font-semibold">{{ $profile['top_product'] ?? '—' }}</dd></div>
            </dl>
        </x-report.panel>

        <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-3">
            <div class="grid min-w-0 grid-cols-1 gap-4">
                {{-- Profile --}}
                <x-report.panel :title="__('app.general_information')">
                    <dl class="m-0 space-y-2 px-5 py-4 text-sm">
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.client_type') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ __('customer.'.($customer->client_type ?: 'physical_person')) }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.customer_email') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $customer->customer_email }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.customer_phone') }}</dt><dd class="m-0 min-w-0 break-words text-end font-mono">{{ $customer->customer_phone }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.whatsapp_number') }}</dt><dd class="m-0 min-w-0 break-words text-end font-mono">{{ $customer->whatsapp_number ?: '—' }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.responsible_person') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $customer->responsible_person ?: '—' }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.tax_identification_number') }}</dt><dd class="m-0 min-w-0 break-words text-end font-mono">{{ $customer->tax_identification_number ?: '—' }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.iban') }}</dt><dd class="m-0 min-w-0 break-words text-end font-mono">{{ $customer->iban ?: '—' }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.city') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $customer->city }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.country') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $customer->country }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.address') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $customer->address }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.note') }}</dt><dd class="m-0 min-w-0 break-words text-end">{{ $customer->note ?: '—' }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.document') }}</dt><dd class="m-0 min-w-0 break-words text-end">@if ($customer->getFirstMediaUrl('documents'))<a href="{{ $customer->getFirstMediaUrl('documents') }}" target="_blank">{{ $customer->getFirstMedia('documents')->file_name }}</a>@else — @endif</dd></div>
                    </dl>
                </x-report.panel>

                {{-- Credit details --}}
                <x-report.panel :title="__('customer.credit_details')">
                    <dl class="m-0 space-y-2 px-5 py-4 text-sm">
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customer.credit_allowed') }}</dt>
                            <dd class="m-0 text-end">
                                @if ($credit['allowed'])
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-emerald-100 text-emerald-700">{{ __('customer.allowed') }}</span>
                                @else
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-surface-2 text-ink">{{ __('customer.not_allowed') }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customers.credit_limit') }}</dt><dd class="m-0 text-end font-mono">{{ format_currency($credit['limit']) }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customers.current_balance') }}</dt>
                            <dd class="m-0 text-end font-mono {{ $credit['over_limit'] ? 'font-bold text-danger' : '' }}">
                                {{ format_currency($credit['balance']) }}
                                @if ($credit['over_limit'])
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold ms-1 bg-red-100 text-red-700">{{ __('customers.over_credit_limit') }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('customers.available_credit') }}</dt><dd class="m-0 text-end font-mono">{{ format_currency($credit['available']) }}</dd></div>
                    </dl>
                </x-report.panel>
            </div>

            <div class="grid min-w-0 grid-cols-1 gap-4 xl:col-span-2">
                {{-- Orders --}}
                <x-report.panel :title="__('customer.orders').' ('.$sales->count().')'">
                    <div class="overflow-x-auto max-md:p-3">
                        <x-ui.view-toggle />
                        <div class="data-list" role="table">
                            <div class="dl-head" role="rowgroup">
                                <div class="dl-row" role="row">
                                    <div class="dl-th" role="columnheader">{{ __('sales.reference') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('sales.date') }}</div>
                                    <div class="dl-th !text-end" role="columnheader">{{ __('sales.total') }}</div>
                                    <div class="dl-th !text-end" role="columnheader">{{ __('sales.paid') }}</div>
                                    <div class="dl-th !text-end" role="columnheader">{{ __('sales.due') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('sales.status') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('sales.payment_status') }}</div>
                                    <div class="dl-th !text-end" role="columnheader">{{ __('customer.actions') }}</div>
                                </div>
                            </div>
                            <div class="dl-body" role="rowgroup">
                                @forelse ($sales as $sale)
                                    <div class="dl-row" wire:key="cust-sale-{{ $sale->id }}" role="row">
                                        <div class="dl-td" data-label="{{ __('sales.reference') }}" role="cell">
                                            <span class="font-mono font-semibold">{{ $sale->reference }}</span>
                                            @if ($sale->saleDetails->isNotEmpty())
                                                <details class="text-sm text-ink-3">
                                                    <summary>{{ __('customer.items') }} ({{ $sale->saleDetails->count() }})</summary>
                                                    <ul class="mb-0 ps-3">
                                                        @foreach ($sale->saleDetails as $line)
                                                            <li>{{ $line->quantity }} × {{ $line->product_name }}</li>
                                                        @endforeach
                                                    </ul>
                                                </details>
                                            @endif
                                        </div>
                                        <div class="dl-td" data-label="{{ __('sales.date') }}" role="cell">{{ $sale->date }}</div>
                                        <div class="dl-td text-end font-mono" data-label="{{ __('sales.total') }}" role="cell">{{ format_currency($sale->total_amount) }}</div>
                                        <div class="dl-td text-end font-mono text-ok" data-label="{{ __('sales.paid') }}" role="cell">{{ format_currency($sale->paid_amount) }}</div>
                                        <div class="dl-td text-end font-mono {{ $sale->due_amount > 0 ? 'text-danger' : '' }}" data-label="{{ __('sales.due') }}" role="cell">{{ format_currency($sale->due_amount) }}</div>
                                        <div class="dl-td" data-label="{{ __('sales.status') }}" role="cell">@include('sale.partials.status', ['data' => $sale])</div>
                                        <div class="dl-td" data-label="{{ __('sales.payment_status') }}" role="cell">@include('sale.partials.payment-status', ['data' => $sale])</div>
                                        <div class="dl-td text-end" data-label="{{ __('customer.actions') }}" role="cell">
                                            <div class="inline-flex gap-2">
                                                @can('show_sales')
                                                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-outline btn-sm" title="{{ __('customer.details') }}"><i class="bi bi-eye"></i></a>
                                                @endcan
                                                @can('access_sale_payments')
                                                    <a href="{{ route('sale-payments.index', $sale->id) }}" class="btn btn-outline btn-sm" title="{{ __('customer.show_payments') }}"><i class="bi bi-cash-coin"></i></a>
                                                    @if ($sale->due_amount > 0)
                                                        <a href="{{ route('sale-payments.create', $sale->id) }}" class="btn btn-outline btn-sm" title="{{ __('customer.add_payment') }}"><i class="bi bi-plus-circle"></i></a>
                                                    @endif
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('customer.no_orders') }}</div></div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </x-report.panel>

                {{-- Products bought --}}
                <x-report.panel :title="__('customer.products_bought').' ('.$products->count().')'">
                    <div class="overflow-x-auto max-md:p-3">
                        <x-ui.view-toggle />
                        <div class="data-list" role="table">
                            <div class="dl-head" role="rowgroup">
                                <div class="dl-row" role="row">
                                    <div class="dl-th" role="columnheader">{{ __('customer.product') }}</div>
                                    <div class="dl-th !text-end" role="columnheader">{{ __('customer.quantity') }}</div>
                                    <div class="dl-th !text-end" role="columnheader">{{ __('sales.total') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('customer.last_bought') }}</div>
                                </div>
                            </div>
                            <div class="dl-body" role="rowgroup">
                                @forelse ($products as $product)
                                    <div class="dl-row" wire:key="cust-product-{{ $loop->index }}" role="row">
                                        <div class="dl-td" data-label="{{ __('customer.product') }}" role="cell"><span class="font-semibold">{{ $product['name'] }}</span> <span class="text-ink-3 text-sm">{{ $product['code'] }}</span></div>
                                        <div class="dl-td text-end font-mono" data-label="{{ __('customer.quantity') }}" role="cell">{{ $product['quantity'] }}</div>
                                        <div class="dl-td text-end font-mono" data-label="{{ __('sales.total') }}" role="cell">{{ format_currency($product['amount']) }}</div>
                                        <div class="dl-td" data-label="{{ __('customer.last_bought') }}" role="cell">{{ $product['last_date'] }}</div>
                                    </div>
                                @empty
                                    <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('customer.no_products_bought') }}</div></div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </x-report.panel>

                {{-- Payments --}}
                <x-report.panel :title="__('customer.payments').' ('.$payments->count().')'">
                    <div class="overflow-x-auto max-md:p-3">
                        <x-ui.view-toggle />
                        <div class="data-list" role="table">
                            <div class="dl-head" role="rowgroup">
                                <div class="dl-row" role="row">
                                    <div class="dl-th" role="columnheader">{{ __('sales.date') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('sales.reference') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('sales.payment_method') }}</div>
                                    <div class="dl-th !text-end" role="columnheader">{{ __('sales.amount') }}</div>
                                </div>
                            </div>
                            <div class="dl-body" role="rowgroup">
                                @forelse ($payments as $payment)
                                    <div class="dl-row" wire:key="cust-pay-{{ $payment->id }}" role="row">
                                        <div class="dl-td" data-label="{{ __('sales.date') }}" role="cell">{{ $payment->date }}</div>
                                        <div class="dl-td font-mono font-semibold" data-label="{{ __('sales.reference') }}" role="cell">{{ $payment->reference }}</div>
                                        <div class="dl-td" data-label="{{ __('sales.payment_method') }}" role="cell">{{ $payment->payment_method ?: '—' }}</div>
                                        <div class="dl-td text-end font-mono text-ok" data-label="{{ __('sales.amount') }}" role="cell">{{ format_currency($payment->amount) }}</div>
                                    </div>
                                @empty
                                    <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('customer.no_payments') }}</div></div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </x-report.panel>
            </div>
        </div>
    </x-report.page>
</div>
