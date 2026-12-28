@extends('layouts.app')

@section('title', __('commande.details'))

@section('content')
    <div class="container-fluid">
        @include('utils.alerts')

        @php
            $deliveredQuantities = $commande->deliveredQuantities();
            $remainingQuantities = $commande->remainingQuantities();
        @endphp

        @if($commande->bonLivraison)
            <x-document-chain current="commande" :quotation="$commande->quotation ?? optional($commande->bonCommande)->quotation" :bon-commande="$commande->bonCommande" :commande="$commande" :bon-livraison="$commande->bonLivraison" :sale="optional($commande->bonLivraison)->sale ?? $commande->sale" />
        @else
            <x-document-chain current="commande" :quotation="$commande->quotation ?? optional($commande->bonCommande)->quotation" :bon-commande="$commande->bonCommande" :commande="$commande" :sale="$commande->sale" />
        @endif

        <div class="card">
            <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl d-flex flex-wrap align-items-center">
                <div>
                    {{ __('commande.reference') }}: <strong>{{ $commande->reference }}</strong>
                    @include('commande.partials.status', ['data' => $commande])
                </div>
                <div class="mfs-auto d-print-none">
                    @if($commande->status === \App\Models\Commande::STATUS_PENDING)
                        @can('confirm_commandes')
                            <form class="d-inline" action="{{ route('commandes.confirm', $commande->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-check2-circle"></i> {{ __('commande.confirm') }}</button>
                            </form>
                        @endcan
                    @endif
                    @if(! $commande->isFullyDelivered())
                        @can('convert_commandes_to_bon_livraison')
                            <form class="d-inline" action="{{ route('commandes.convert-bon-livraison', $commande->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-info"><i class="bi bi-truck"></i> {{ __('commande.create-bon-livraison') }}</button>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="collapse" data-bs-target="#partial-shipping">
                                <i class="bi bi-truck"></i> {{ __('commande.create-partial-bon-livraison') }}
                            </button>
                        @endcan
                    @endif
                    @if(! $commande->hasStockExit())
                        @can('convert_commandes_to_stock_exit')
                            <form class="d-inline" action="{{ route('commandes.convert-stock-exit', $commande->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-warning hover:border-amber-600"><i class="bi bi-box-arrow-up"></i> {{ __('commande.create-stock-exit') }}</button>
                            </form>
                        @endcan
                    @endif
                    @if(! $commande->isInvoiced())
                        @can('convert_commandes')
                            <form class="d-inline" action="{{ route('commandes.convert', $commande->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-receipt"></i> {{ __('commande.generate-facture') }}</button>
                            </form>
                        @endcan
                    @endif
                </div>
            </div>
            <div class="flex-auto p-2">
                <div class="row mb-4">
                    <div class="col-sm-4 mb-3 mb-md-0">
                        <h5 class="mb-2 border-bottom pb-2">{{ __('commande.company_info') }}</h5>
                        <div><strong>{{ settings()->company_name }}</strong></div>
                        <div>{{ settings()->company_address }}</div>
                        <div>{{ __('commande.email') }}: {{ settings()->company_email }}</div>
                        <div>{{ __('commande.phone') }}: {{ settings()->company_phone }}</div>
                    </div>
                    <div class="col-sm-4 mb-3 mb-md-0">
                        <h5 class="mb-2 border-bottom pb-2">{{ __('commande.customer_info') }}</h5>
                        <div><strong>{{ $customer->customer_name }}</strong></div>
                        <div>{{ $customer->address }}</div>
                        <div>{{ __('commande.email') }}: {{ $customer->customer_email }}</div>
                        <div>{{ __('commande.phone') }}: {{ $customer->customer_phone }}</div>
                    </div>
                    <div class="col-sm-4 mb-3 mb-md-0">
                        <h5 class="mb-2 border-bottom pb-2">{{ __('commande.order_info') }}</h5>
                        <div>{{ __('commande.reference') }}: <strong>{{ $commande->reference }}</strong></div>
                        <div>{{ __('commande.date') }}: {{ $commande->date }}</div>
                        <div>{{ __('commande.status_label') }}: <strong>{{ __('commande.status_'.$commande->status) }}</strong></div>
                        <div>{{ __('commande.shipping_status_label') }}: <strong>{{ __('commande.shipping_'.$commande->shipping_status) }}</strong></div>
                    </div>
                </div>

                @if($commande->bonLivraisons->isNotEmpty() || $commande->isPartiallyDelivered())
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="mb-2 border-bottom pb-2">{{ __('commande.delivery_progress') }}</h5>
                            <div class="table-responsive">
                                <x-ui.view-toggle />
                                <div class="data-list" role="table">
                                    <div class="dl-head" role="rowgroup">
                                        <div class="dl-row" role="row">
                                            <div class="dl-th" role="columnheader">{{ __('commande.product') }}</div>
                                            <div class="dl-th text-end" role="columnheader">{{ __('commande.ordered_quantity') }}</div>
                                            <div class="dl-th text-end" role="columnheader">{{ __('commande.delivered_quantity') }}</div>
                                            <div class="dl-th text-end" role="columnheader">{{ __('commande.remaining_quantity') }}</div>
                                        </div>
                                    </div>
                                    <div class="dl-body" role="rowgroup">
                                        @foreach($commande->commandeDetails as $item)
                                            <div class="dl-row" role="row">
                                                <div class="dl-td" data-label="{{ __('commande.product') }}" role="cell">{{ $item->product_name }}</div>
                                                <div class="dl-td text-end" data-label="{{ __('commande.ordered_quantity') }}" role="cell">{{ $item->quantity }}</div>
                                                <div class="dl-td text-end" data-label="{{ __('commande.delivered_quantity') }}" role="cell">{{ $deliveredQuantities[$item->id] ?? 0 }}</div>
                                                <div class="dl-td text-end fw-bold" data-label="{{ __('commande.remaining_quantity') }}" role="cell">{{ $remainingQuantities[$item->id] ?? 0 }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if(! $commande->isFullyDelivered())
                    @can('convert_commandes_to_bon_livraison')
                        <div class="collapse mb-4 d-print-none" id="partial-shipping">
                            <div class="card border">
                                <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                                    {{ __('commande.create-partial-bon-livraison') }}
                                </div>
                                <div class="flex-auto p-3">
                                    <p class="text-muted small">{{ __('commande.partial-shipping-help') }}</p>
                                    <form action="{{ route('commandes.convert-bon-livraison', $commande->id) }}" method="POST">
                                        @csrf
                                        <div class="table-responsive">
                                            <x-ui.view-toggle />
                                            <div class="data-list" role="table">
                                                <div class="dl-head" role="rowgroup">
                                                    <div class="dl-row" role="row">
                                                        <div class="dl-th" role="columnheader">{{ __('commande.product') }}</div>
                                                        <div class="dl-th text-end" role="columnheader">{{ __('commande.remaining_quantity') }}</div>
                                                        <div class="dl-th text-end" style="width: 140px;" role="columnheader">{{ __('commande.to_deliver') }}</div>
                                                    </div>
                                                </div>
                                                <div class="dl-body" role="rowgroup">
                                                    @foreach($commande->commandeDetails as $item)
                                                        @php($lineRemaining = $remainingQuantities[$item->id] ?? 0)
                                                        <div class="dl-row" role="row">
                                                            <div class="dl-td" data-label="{{ __('commande.product') }}" role="cell">{{ $item->product_name }} <span class="text-muted">({{ $item->product_code }})</span></div>
                                                            <div class="dl-td text-end" data-label="{{ __('commande.remaining_quantity') }}" role="cell">{{ $lineRemaining }}</div>
                                                            <div class="dl-td text-end" data-label="{{ __('commande.to_deliver') }}" role="cell">
                                                                <input type="number" name="quantities[{{ $item->id }}]"
                                                                    class="form-control form-control-sm text-end"
                                                                    min="0" max="{{ $lineRemaining }}" value="0"
                                                                    @disabled($lineRemaining === 0)>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-info"><i class="bi bi-truck"></i> {{ __('commande.ship') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endcan
                @endif

                <div class="row">
                    @foreach($commande->commandeDetails as $item)
                        <div class="col-xl-4 col-lg-6 mb-4">
                            <div class="card border h-100">
                                <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl">
                                    {{ $item->product_name }}
                                    <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-emerald-100 text-emerald-700">{{ $item->product_code }}</span>
                                </div>
                                <div class="flex-auto p-2">
                                    <ul class="list-group list-group-flush mb-0">
                                        <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('commande.net_unit_price') }}</span><span>{{ format_currency($item->unit_price) }}</span></li>
                                        <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('commande.quantity') }}</span><span>{{ $item->quantity }}</span></li>
                                        <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('commande.discount') }}</span><span>{{ format_currency($item->product_discount_amount) }}</span></li>
                                        <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('commande.tax') }}</span><span>{{ format_currency($item->product_tax_amount) }}</span></li>
                                        <li class="list-group-item d-flex justify-content-between px-0"><span>{{ __('commande.sub_total') }}</span><span class="fw-bold">{{ format_currency($item->sub_total) }}</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="row">
                    <div class="col-lg-4 col-sm-5 ml-md-auto">
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between"><strong>{{ __('commande.discount') }} ({{ $commande->discount_percentage }}%)</strong><span>{{ format_currency($commande->discount_amount) }}</span></li>
                            <li class="list-group-item d-flex justify-content-between"><strong>{{ __('commande.tax') }} ({{ $commande->tax_percentage }}%)</strong><span>{{ format_currency($commande->tax_amount) }}</span></li>
                            <li class="list-group-item d-flex justify-content-between"><strong>{{ __('commande.shipping') }}</strong><span>{{ format_currency($commande->shipping_amount) }}</span></li>
                            <li class="list-group-item d-flex justify-content-between"><strong>{{ __('commande.grand_total') }}</strong><strong>{{ format_currency($commande->total_amount) }}</strong></li>
                        </ul>
                    </div>
                </div>

                @if($commande->note)
                    <p class="mt-3"><span class="fw-bold">{{ __('commande.note') }}:</span> {{ $commande->note }}</p>
                @endif
            </div>
        </div>
    </div>
@endsection
