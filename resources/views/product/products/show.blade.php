@extends('layouts.app')

@section('title', __('product.product_details'))

@section('content')
    <div class="container-fluid mb-4">
        <!-- Product Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm bg-gradient">
                    <div class="flex-auto p-2">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h2 class="mb-2">
                                    <i class="bi bi-box-seam"></i> {{ $product->product_name }}
                                </h2>
                                <p class="mb-0"><small class="opacity-75">{{ __('product.product_code') }}: <strong>{{ $product->product_code }}</strong></small></p>
                                <p class="mb-0"><small class="opacity-75">{{ __('product.category') }}: <strong>{{ $product->category->category_name }}</strong></small></p>
                            </div>
                            <div class="col-md-6 text-end">
                                <div class="display-6 fw-bold">{{ format_currency($product->product_price) }}</div>
                                <small class="opacity-75">Selling Price</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Basic Information -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl bg-light border-bottom">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> {{ __('product.product_details') }}</h5>
                    </div>
                    <div class="flex-auto p-2">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex justify-content-between align-items-center pb-2 border-bottom mb-2">
                                    <label class="text-muted small"><i class="bi bi-upc-scan"></i> Barcode Symbology</label>
                                    <span class="fw-bold">{{ $product->product_barcode_symbology }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pb-2 border-bottom mb-2">
                                    <label class="text-muted small"><i class="bi bi-truck"></i> Supplier</label>
                                    <span class="fw-bold">{{ optional($product->supplier)->supplier_name ?? '<span class="text-muted">N/A</span>' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pb-2 border-bottom mb-2">
                                    <label class="text-muted small"><i class="bi bi-tags"></i> {{ __('tags.label') }}</label>
                                    <span class="fw-bold small">{{ $product->tags->pluck('name')->implode(', ') ?: 'N/A' }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <label class="text-muted small"><i class="bi bi-file-text"></i> Note</label>
                                    <span class="fw-bold small">{{ $product->product_note ?? 'N/A' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex justify-content-between align-items-center pb-2 border-bottom mb-2">
                                    <label class="text-muted small"><i class="bi bi-brightness-high"></i> Unit</label>
                                    <span class="fw-bold">{{ $product->product_unit }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Cost -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl bg-light border-bottom">
                        <h5 class="mb-0"><i class="bi bi-cash-coin"></i> {{ __('product.pricing_and_cost') }}</h5>
                    </div>
                    <div class="flex-auto p-2">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">{{ __('product.cost_price') }}</small>
                                    <h4 class="mb-0 text-success">{{ format_currency($product->product_cost) }}</h4>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">{{ __('product.selling_price') }}</small>
                                    <h4 class="mb-0 text-primary">{{ format_currency($product->product_price) }}</h4>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="relative px-5 py-3 mb-4 rounded-md border border-transparent bg-indigo-50 text-indigo-700 border-indigo-200 mb-0">
                                    <i class="bi bi-percent"></i> Profit Margin: <strong>{{ $product->product_price > 0 ? number_format((($product->product_price - $product->product_cost) / $product->product_price * 100), 2) . '%' : 'N/A' }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stock Information -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl bg-light border-bottom">
                        <h5 class="mb-0"><i class="bi bi-box2"></i> Stock Information</h5>
                    </div>
                    <div class="flex-auto p-2">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">{{ __('product.current_quantity') }}</small>
                                    <h4 class="mb-0">{{ $product->product_quantity }} <small class="text-muted">{{ $product->product_unit }}</small></h4>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">{{ __('product.alert_threshold') }}</small>
                                    <h4 class="mb-0">{{ $product->product_stock_alert }} <small class="text-muted">{{ $product->product_unit }}</small></h4>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">{{ __('product.stock_alert_max') }}</small>
                                    <h4 class="mb-0">{{ $product->product_stock_alert_max ?? '—' }} @if($product->product_stock_alert_max)<small class="text-muted">{{ $product->product_unit }}</small>@endif</h4>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="text-muted small d-block mb-2"><i class="bi bi-graph-up"></i> Stock Worth</label>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="p-3 bg-success bg-opacity-10 rounded">
                                            <small class="text-white d-block mb-1">{{__('product.by_cost')}}</small>
                                            <h5 class="mb-0 text-success">{{ format_currency($product->product_cost * $product->product_quantity) }}</h5>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 bg-primary bg-opacity-10 rounded">
                                            <small class="text-white d-block mb-1">{{__('product.by_price')}}</small>
                                            <h5 class="mb-0 text-primary">{{ format_currency($product->product_price * $product->product_quantity) }}</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tax Information -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl bg-light border-bottom">
                        <h5 class="mb-0"><i class="bi bi-calculator"></i> {{ __('product.tax_information') }}</h5>
                    </div>
                    <div class="flex-auto p-2">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                                    <label class="text-muted small">{{ __('product.tax_rate') }}</label>
                                    <span class="fw-bold">{{ $product->product_order_tax ?? 'N/A' }}%</span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                                    <label class="text-muted small">{{ __('product.tax_type') }}</label>
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-{{ $product->product_tax_type == 1 ? 'warning' : 'success' }}">
                                        @if($product->product_tax_type == 1)
                                            Exclusive
                                        @elseif($product->product_tax_type == 2)
                                            Inclusive
                                        @else
                                            N/A
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                        @if($product->taxes->isNotEmpty())
                            <div class="pt-2 border-top">
                                <label class="text-muted small d-block mb-2">{{ __('taxes.select_taxes') }}</label>
                                @foreach($product->taxes as $tax)
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-secondary me-1">
                                        {{ $tax->name }} ({{ $tax->type === 'fixed' ? format_currency($tax->rate) : rtrim(rtrim(number_format($tax->rate, 2), '0'), '.').'%' }})
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Orders -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl bg-light border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-receipt"></i> {{ __('product.orders') }}</h5>
                        <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-secondary">{{ $orders->count() }}</span>
                    </div>
                    <div class="flex-auto p-2 p-0">
                        @if($orders->isEmpty())
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                {{ __('product.no_orders') }}
                            </div>
                        @else
                            <div class="block w-full overflow-x-auto">
                                <x-ui.view-toggle />
                                <div class="data-list" role="table">
                                    <div class="dl-head table-light" role="rowgroup">
                                        <div class="dl-row" role="row">
                                            <div class="dl-th" role="columnheader">{{ __('product.date') }}</div>
                                            <div class="dl-th" role="columnheader">{{ __('product.type') }}</div>
                                            <div class="dl-th" role="columnheader">{{ __('product.reference') }}</div>
                                            <div class="dl-th" role="columnheader">{{ __('product.customer') }}</div>
                                            <div class="dl-th" role="columnheader">{{ __('product.status') }}</div>
                                            <div class="dl-th text-end" role="columnheader">{{ __('product.quantity') }}</div>
                                        </div>
                                    </div>
                                    <div class="dl-body" role="rowgroup">
                                        @foreach($orders as $order)
                                            <div class="dl-row" role="row">
                                                <div class="dl-td" data-label="{{ __('product.date') }}" role="cell">
                                                    <span class="d-block">{{ optional($order['date'])->format('d M Y') }}</span>
                                                    <small class="text-muted">{{ optional($order['date'])->format('H:i') }}</small>
                                                </div>
                                                <div class="dl-td" data-label="{{ __('product.type') }}" role="cell">
                                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-{{ $order['badge'] }}">{{ $order['label'] }}</span>
                                                </div>
                                                <div class="dl-td" data-label="{{ __('product.reference') }}" role="cell">
                                                    @if($order['route'])
                                                        <a href="{{ $order['route'] }}">{{ $order['reference'] ?? '—' }}</a>
                                                    @else
                                                        {{ $order['reference'] ?? '—' }}
                                                    @endif
                                                </div>
                                                <div class="dl-td" data-label="{{ __('product.customer') }}" role="cell">{{ $order['party'] ?? '—' }}</div>
                                                <div class="dl-td" data-label="{{ __('product.status') }}" role="cell"><span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-light text-dark text-capitalize">{{ $order['status'] ?? '—' }}</span></div>
                                                <div class="dl-td text-end" data-label="{{ __('product.quantity') }}" role="cell">{{ $order['quantity'] }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Transaction History -->
                <div class="card border-0 shadow-sm">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl bg-light border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> {{ __('product.transaction_history') }}</h5>
                        <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-secondary">{{ $transactions->count() }}</span>
                    </div>
                    <div class="flex-auto p-2 p-0">
                        @if($transactions->isEmpty())
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                {{ __('product.no_transactions') }}
                            </div>
                        @else
                            <div class="block w-full overflow-x-auto">
                                <x-ui.view-toggle />
                                <div class="data-list" role="table">
                                    <div class="dl-head table-light" role="rowgroup">
                                        <div class="dl-row" role="row">
                                            <div class="dl-th" role="columnheader">{{ __('product.date') }}</div>
                                            <div class="dl-th" role="columnheader">{{ __('product.type') }}</div>
                                            <div class="dl-th" role="columnheader">{{ __('product.reference') }}</div>
                                            <div class="dl-th" role="columnheader">{{ __('product.party') }}</div>
                                            <div class="dl-th text-end" role="columnheader">{{ __('product.quantity') }}</div>
                                            <div class="dl-th text-end" role="columnheader">{{ __('product.unit_price') }}</div>
                                            <div class="dl-th text-end" role="columnheader">{{ __('product.subtotal') }}</div>
                                        </div>
                                    </div>
                                    <div class="dl-body" role="rowgroup">
                                        @foreach($transactions as $transaction)
                                            <div class="dl-row" role="row">
                                                <div class="dl-td" data-label="{{ __('product.date') }}" role="cell">
                                                    <span class="d-block">{{ optional($transaction['date'])->format('d M Y') }}</span>
                                                    <small class="text-muted">{{ optional($transaction['date'])->format('H:i') }}</small>
                                                </div>
                                                <div class="dl-td" data-label="{{ __('product.type') }}" role="cell">
                                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-{{ $transaction['badge'] }}">{{ $transaction['label'] }}</span>
                                                </div>
                                                <div class="dl-td" data-label="{{ __('product.reference') }}" role="cell">
                                                    @if($transaction['route'])
                                                        <a href="{{ $transaction['route'] }}">{{ $transaction['reference'] ?? '—' }}</a>
                                                    @else
                                                        {{ $transaction['reference'] ?? '—' }}
                                                    @endif
                                                </div>
                                                <div class="dl-td" data-label="{{ __('product.party') }}" role="cell">{{ $transaction['party'] ?? '—' }}</div>
                                                <div class="dl-td text-end" data-label="{{ __('product.quantity') }}" role="cell">{{ $transaction['quantity'] }}</div>
                                                <div class="dl-td text-end" data-label="{{ __('product.unit_price') }}" role="cell">{{ format_currency($transaction['unit_price']) }}</div>
                                                <div class="dl-td text-end fw-bold" data-label="{{ __('product.subtotal') }}" role="cell">{{ format_currency($transaction['sub_total']) }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-3">
                <!-- Product Image -->
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl bg-light border-bottom">
                        <h5 class="mb-0"><i class="bi bi-image"></i> {{ __('product.product_image') }}</h5>
                    </div>
                    <div class="flex-auto p-2 text-center">
                        @forelse($product->getMedia('images') as $media)
                            <img src="{{ $media->getUrl() }}" alt="Product Image" class="img-contain-300 img-fluid rounded mb-2">
                        @empty
                            <img src="{{ $product->getFirstMediaUrl('images') }}" alt="Product Image" class="img-contain-300 img-fluid rounded mb-2">
                        @endforelse
                    </div>
                </div>

                <!-- Barcode Section -->
                <div class="card border-0 shadow-sm">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl bg-light border-bottom">
                        <h5 class="mb-0"><i class="bi bi-qr-code"></i> {{ __('product.barcode') }}</h5>
                    </div>
                    <div class="flex-auto p-2 text-center">
                        <div class="mb-3">
                            {!! \Milon\Barcode\Facades\DNS1DFacade::getBarCodeSVG($product->product_code, $product->product_barcode_symbology, 2, 110) !!}
                        </div>
                        <small class="text-muted d-block">{{ $product->product_code }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection



