{{-- Full-page Livewire component: single root, shell provides chrome. --}}
<div>
<div class="container-fluid">
    {{-- Page-level actions --}}
    <div class="d-flex flex-wrap justify-content-end gap-2 mb-3">
        <a href="{{ route('customers.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> {{ __('customer.back_to_list') }}
        </a>
        @can('create_sales')
            <a href="{{ route('sales.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-circle me-1"></i> {{ __('customer.new_sale') }}
            </a>
        @endcan
        @can('create_old_payments')
            @if ($totals['due'] > 0)
                <a href="{{ route('old-payments.create', ['customer' => $customer->id]) }}" class="btn btn-sm btn-success">
                    <i class="bi bi-cash-coin me-1"></i> {{ __('old_payments.new') }}
                </a>
            @endif
        @endcan
        @can('edit_customers')
            <a href="{{ route('customers.prices', $customer->id) }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-tags me-1"></i> {{ __('customer.price_list') }}
            </a>
        @endcan
        @can('update_customers')
            <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-secondary">
                <i class="bi bi-pencil me-1"></i> {{ __('customer.edit') }}
            </a>
        @endcan
    </div>

    {{-- Short profile --}}
    <div class="card mb-3">
        <div class="flex flex-wrap items-center gap-4 p-3">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-slate-200 text-xl font-bold text-slate-700">
                {{ mb_strtoupper(mb_substr($customer->customer_name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1 basis-48">
                <div class="fw-bold fs-5">{{ $customer->customer_name }}</div>
                <div class="text-slate-500 text-sm">
                    {{ __('customer.'.($customer->client_type ?: 'physical_person')) }}
                    @if ($customer->city) · {{ $customer->city }} @endif
                    @if ($profile['first_order']) · {{ __('customer.customer_since', ['date' => $profile['first_order']]) }} @endif
                </div>
                <div class="mt-1">
                    @if ($sales->isEmpty())
                        <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-slate-200 text-slate-700">{{ __('customer.no_orders') }}</span>
                    @elseif ($profile['unpaid_orders'] === 0)
                        <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-emerald-100 text-emerald-700">{{ __('customer.payment_completed') }}</span>
                    @else
                        <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-red-100 text-red-700">{{ __('customer.payment_not_completed') }}: {{ format_currency($totals['due']) }}</span>
                    @endif
                </div>
            </div>
            <dl class="mb-0 grid grid-cols-2 gap-x-6 gap-y-2 md:grid-cols-4">
                <div><dt class="text-slate-500 text-sm">{{ __('customer.paid_orders') }}</dt><dd class="mb-0 fw-bold">{{ $profile['paid_orders'] }} / {{ $sales->count() }}</dd></div>
                <div><dt class="text-slate-500 text-sm">{{ __('customer.unpaid_orders') }}</dt><dd class="mb-0 fw-bold">{{ $profile['unpaid_orders'] }}</dd></div>
                <div><dt class="text-slate-500 text-sm">{{ __('customer.last_order') }}</dt><dd class="mb-0 fw-bold">{{ $profile['last_order'] ?? '—' }}</dd></div>
                <div><dt class="text-slate-500 text-sm">{{ __('customer.top_product') }}</dt><dd class="mb-0 fw-bold">{{ $profile['top_product'] ?? '—' }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="row">
        {{-- Profile --}}
        <div class="col-lg-4 mb-3">
            <div class="card h-100">
                <div class="flex-auto p-2">
                    @if ($customer->getFirstMediaUrl('images'))
                        <div class="text-center mb-4">
                            <img src="{{ $customer->getFirstMediaUrl('images') }}" class="img-max-180 img-fluid img-thumbnail rounded-circle" alt="Customer Image">
                        </div>
                    @endif
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.customer_name') }}</span><span>{{ $customer->customer_name }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.client_type') }}</span><span>{{ __('customer.'.($customer->client_type ?: 'physical_person')) }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.customer_email') }}</span><span>{{ $customer->customer_email }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.customer_phone') }}</span><span>{{ $customer->customer_phone }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.whatsapp_number') }}</span><span>{{ $customer->whatsapp_number ?: '—' }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.responsible_person') }}</span><span>{{ $customer->responsible_person ?: '—' }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.tax_identification_number') }}</span><span>{{ $customer->tax_identification_number ?: '—' }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.iban') }}</span><span>{{ $customer->iban ?: '—' }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.city') }}</span><span>{{ $customer->city }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.country') }}</span><span>{{ $customer->country }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.address') }}</span><span>{{ $customer->address }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.note') }}</span><span>{{ $customer->note ?: '—' }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.document') }}</span><span>@if ($customer->getFirstMediaUrl('documents'))<a href="{{ $customer->getFirstMediaUrl('documents') }}" target="_blank">{{ $customer->getFirstMedia('documents')->file_name }}</a>@else—@endif</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            {{-- Account summary --}}
            <div class="card mb-3">
                <div class="px-3 py-2 bg-slate-50 border-bottom fw-bold">{{ __('customer.account_summary') }}</div>
                <div class="flex-auto p-3">
                    <div class="row text-center g-3">
                        <div class="col-4">
                            <div class="text-slate-500 text-sm">{{ __('customer.total_ordered') }}</div>
                            <div class="fw-bold fs-5">{{ format_currency($totals['total']) }}</div>
                        </div>
                        <div class="col-4">
                            <div class="text-slate-500 text-sm">{{ __('customer.total_paid') }}</div>
                            <div class="fw-bold fs-5 text-emerald-600">{{ format_currency($totals['paid']) }}</div>
                        </div>
                        <div class="col-4">
                            <div class="text-slate-500 text-sm">{{ __('customer.total_due') }}</div>
                            <div class="fw-bold fs-5 {{ $totals['due'] > 0 ? 'text-red-600' : '' }}">{{ format_currency($totals['due']) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Credit details --}}
            <div class="card mb-3">
                <div class="px-3 py-2 bg-slate-50 border-bottom fw-bold">{{ __('customer.credit_details') }}</div>
                <div class="flex-auto p-2">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customer.credit_allowed') }}</span>
                            <span>
                                @if ($credit['allowed'])
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-emerald-100 text-emerald-700">{{ __('customer.allowed') }}</span>
                                @else
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-slate-200 text-slate-700">{{ __('customer.not_allowed') }}</span>
                                @endif
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customers.credit_limit') }}</span><span>{{ format_currency($credit['limit']) }}</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customers.current_balance') }}</span>
                            <span class="{{ $credit['over_limit'] ? 'text-red-600 fw-bold' : '' }}">
                                {{ format_currency($credit['balance']) }}
                                @if ($credit['over_limit'])
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold bg-red-100 text-red-700 ms-1">{{ __('customers.over_credit_limit') }}</span>
                                @endif
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between"><span class="fw-bold">{{ __('customers.available_credit') }}</span><span>{{ format_currency($credit['available']) }}</span></li>
                    </ul>
                </div>
            </div>

            {{-- Orders --}}
            <div class="card mb-3">
                <div class="px-3 py-2 bg-slate-50 border-bottom fw-bold">{{ __('customer.orders') }} <span class="text-slate-500">({{ $sales->count() }})</span></div>
                <div class="flex-auto p-0">
                    <div class="table-responsive">
                        <x-ui.view-toggle />
                        <div class="data-list" role="table">
                            <div class="dl-head" role="rowgroup">
                                <div class="dl-row" role="row">
                                    <div class="dl-th" role="columnheader">{{ __('sales.reference') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('sales.date') }}</div>
                                    <div class="dl-th text-end" role="columnheader">{{ __('sales.total') }}</div>
                                    <div class="dl-th text-end" role="columnheader">{{ __('sales.paid') }}</div>
                                    <div class="dl-th text-end" role="columnheader">{{ __('sales.due') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('sales.status') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('sales.payment_status') }}</div>
                                    <div class="dl-th text-end" role="columnheader">{{ __('customer.actions') }}</div>
                                </div>
                            </div>
                            <div class="dl-body" role="rowgroup">
                                @forelse ($sales as $sale)
                                    <div class="dl-row" wire:key="cust-sale-{{ $sale->id }}" role="row">
                                        <div class="dl-td" data-label="{{ __('sales.reference') }}" role="cell">
                                            <span class="fw-semibold">{{ $sale->reference }}</span>
                                            @if ($sale->saleDetails->isNotEmpty())
                                                <details class="text-sm text-slate-500">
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
                                        <div class="dl-td text-end" data-label="{{ __('sales.total') }}" role="cell">{{ format_currency($sale->total_amount) }}</div>
                                        <div class="dl-td text-end text-emerald-600" data-label="{{ __('sales.paid') }}" role="cell">{{ format_currency($sale->paid_amount) }}</div>
                                        <div class="dl-td text-end {{ $sale->due_amount > 0 ? 'text-red-600' : '' }}" data-label="{{ __('sales.due') }}" role="cell">{{ format_currency($sale->due_amount) }}</div>
                                        <div class="dl-td" data-label="{{ __('sales.status') }}" role="cell">@include('sale.partials.status', ['data' => $sale])</div>
                                        <div class="dl-td" data-label="{{ __('sales.payment_status') }}" role="cell">@include('sale.partials.payment-status', ['data' => $sale])</div>
                                        <div class="dl-td text-end" data-label="{{ __('customer.actions') }}" role="cell">
                                            <div class="d-flex flex-wrap justify-content-end gap-1">
                                                @can('show_sales')
                                                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-outline" title="{{ __('customer.details') }}"><i class="bi bi-eye"></i></a>
                                                @endcan
                                                @can('access_sale_payments')
                                                    <a href="{{ route('sale-payments.index', $sale->id) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('customer.show_payments') }}"><i class="bi bi-cash-coin"></i></a>
                                                    @if ($sale->due_amount > 0)
                                                        <a href="{{ route('sale-payments.create', $sale->id) }}" class="btn btn-sm btn-outline-success" title="{{ __('customer.add_payment') }}"><i class="bi bi-plus-circle"></i></a>
                                                    @endif
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="dl-row" role="row"><div class="dl-td dl-full text-center text-muted py-3" role="cell">{{ __('customer.no_orders') }}</div></div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Products bought --}}
            <div class="card mb-3">
                <div class="px-3 py-2 bg-slate-50 border-bottom fw-bold">{{ __('customer.products_bought') }} <span class="text-slate-500">({{ $products->count() }})</span></div>
                <div class="flex-auto p-0">
                    <div class="table-responsive">
                        <x-ui.view-toggle />
                        <div class="data-list" role="table">
                            <div class="dl-head" role="rowgroup">
                                <div class="dl-row" role="row">
                                    <div class="dl-th" role="columnheader">{{ __('customer.product') }}</div>
                                    <div class="dl-th text-end" role="columnheader">{{ __('customer.quantity') }}</div>
                                    <div class="dl-th text-end" role="columnheader">{{ __('sales.total') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('customer.last_bought') }}</div>
                                </div>
                            </div>
                            <div class="dl-body" role="rowgroup">
                                @forelse ($products as $product)
                                    <div class="dl-row" wire:key="cust-product-{{ $loop->index }}" role="row">
                                        <div class="dl-td" data-label="{{ __('customer.product') }}" role="cell"><span class="fw-semibold">{{ $product['name'] }}</span> <span class="text-slate-500 text-sm">{{ $product['code'] }}</span></div>
                                        <div class="dl-td text-end" data-label="{{ __('customer.quantity') }}" role="cell">{{ $product['quantity'] }}</div>
                                        <div class="dl-td text-end" data-label="{{ __('sales.total') }}" role="cell">{{ format_currency($product['amount']) }}</div>
                                        <div class="dl-td" data-label="{{ __('customer.last_bought') }}" role="cell">{{ $product['last_date'] }}</div>
                                    </div>
                                @empty
                                    <div class="dl-row" role="row"><div class="dl-td dl-full text-center text-muted py-3" role="cell">{{ __('customer.no_products_bought') }}</div></div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payments --}}
            <div class="card mb-3">
                <div class="px-3 py-2 bg-slate-50 border-bottom fw-bold">{{ __('customer.payments') }} <span class="text-slate-500">({{ $payments->count() }})</span></div>
                <div class="flex-auto p-0">
                    <div class="table-responsive">
                        <x-ui.view-toggle />
                        <div class="data-list" role="table">
                            <div class="dl-head" role="rowgroup">
                                <div class="dl-row" role="row">
                                    <div class="dl-th" role="columnheader">{{ __('sales.date') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('sales.reference') }}</div>
                                    <div class="dl-th" role="columnheader">{{ __('sales.payment_method') }}</div>
                                    <div class="dl-th text-end" role="columnheader">{{ __('sales.amount') }}</div>
                                </div>
                            </div>
                            <div class="dl-body" role="rowgroup">
                                @forelse ($payments as $payment)
                                    <div class="dl-row" wire:key="cust-pay-{{ $payment->id }}" role="row">
                                        <div class="dl-td" data-label="{{ __('sales.date') }}" role="cell">{{ $payment->date }}</div>
                                        <div class="dl-td fw-semibold" data-label="{{ __('sales.reference') }}" role="cell">{{ $payment->reference }}</div>
                                        <div class="dl-td" data-label="{{ __('sales.payment_method') }}" role="cell">{{ $payment->payment_method ?: '—' }}</div>
                                        <div class="dl-td text-end text-emerald-600" data-label="{{ __('sales.amount') }}" role="cell">{{ format_currency($payment->amount) }}</div>
                                    </div>
                                @empty
                                    <div class="dl-row" role="row"><div class="dl-td dl-full text-center text-muted py-3" role="cell">{{ __('customer.no_payments') }}</div></div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
