@extends('layouts.app')

@section('title', __('bonlivraison.details'))

@section('content')
    <div class="container-fluid">
        @include('utils.alerts')

        <x-document-chain
            current="bon_livraison"
            :quotation="optional($bonLivraison->commande)->quotation ?? optional(optional($bonLivraison->commande)->bonCommande)->quotation"
            :bon-commande="optional($bonLivraison->commande)->bonCommande"
            :commande="$bonLivraison->commande"
            :bon-livraison="$bonLivraison"
            :sale="$bonLivraison->sale" />

        <div class="card">
            <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl d-flex flex-wrap align-items-center">
                <div>
                    {{ __('bonlivraison.reference') }}: <strong>{{ $bonLivraison->reference }}</strong>
                    @include('bonlivraison.partials.status', ['data' => $bonLivraison])
                </div>
                <div class="mfs-auto d-print-none">
                    @if($bonLivraison->status === \App\Models\BonLivraison::STATUS_PENDING)
                        @can('deliver_bon_livraisons')
                            <form class="d-inline" action="{{ route('bon-livraisons.deliver', $bonLivraison->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-truck"></i> {{ __('bonlivraison.mark-delivered') }}</button>
                            </form>
                        @endcan
                    @endif
                    @if(! $bonLivraison->isInvoiced())
                        @can('convert_bon_livraisons')
                            <form class="d-inline" action="{{ route('bon-livraisons.convert', $bonLivraison->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-receipt"></i> {{ __('bonlivraison.generate-facture') }}</button>
                            </form>
                        @endcan
                    @endif
                </div>
            </div>
            <div class="flex-auto p-2">
                <div class="row mb-4">
                    <div class="col-sm-4 mb-3 mb-md-0">
                        <h5 class="mb-2 border-bottom pb-2">{{ __('bonlivraison.company_info') }}</h5>
                        <div><strong>{{ settings()->company_name }}</strong></div>
                        <div>{{ settings()->company_address }}</div>
                        <div>{{ __('bonlivraison.email') }}: {{ settings()->company_email }}</div>
                        <div>{{ __('bonlivraison.phone') }}: {{ settings()->company_phone }}</div>
                    </div>
                    <div class="col-sm-4 mb-3 mb-md-0">
                        <h5 class="mb-2 border-bottom pb-2">{{ __('bonlivraison.customer_info') }}</h5>
                        <div><strong>{{ $customer->customer_name }}</strong></div>
                        <div>{{ $customer->address }}</div>
                        <div>{{ __('bonlivraison.email') }}: {{ $customer->customer_email }}</div>
                        <div>{{ __('bonlivraison.phone') }}: {{ $customer->customer_phone }}</div>
                    </div>
                    <div class="col-sm-4 mb-3 mb-md-0">
                        <h5 class="mb-2 border-bottom pb-2">{{ __('bonlivraison.delivery_info') }}</h5>
                        <div>{{ __('bonlivraison.reference') }}: <strong>{{ $bonLivraison->reference }}</strong></div>
                        <div>{{ __('bonlivraison.date') }}: {{ $bonLivraison->date }}</div>
                        <div>{{ __('bonlivraison.status_label') }}: <strong>{{ __('bonlivraison.status_'.$bonLivraison->status) }}</strong></div>
                    </div>
                </div>

                <div class="block w-full overflow-x-auto">
                    <x-ui.view-toggle />
                    <div class="data-list" role="table">
                        <div class="dl-head" role="rowgroup">
                            <div class="dl-row" role="row">
                                <div class="dl-th" role="columnheader">{{ __('bonlivraison.product') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('bonlivraison.code') }}</div>
                                <div class="dl-th text-end" role="columnheader">{{ __('bonlivraison.quantity') }}</div>
                            </div>
                        </div>
                        <div class="dl-body" role="rowgroup">
                            @foreach($bonLivraison->bonLivraisonDetails as $item)
                                <div class="dl-row" role="row">
                                    <div class="dl-td" data-label="{{ __('bonlivraison.product') }}" role="cell">{{ $item->product_name }}</div>
                                    <div class="dl-td" data-label="{{ __('bonlivraison.code') }}" role="cell"><span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-emerald-100 text-emerald-700">{{ $item->product_code }}</span></div>
                                    <div class="dl-td text-end fw-bold" data-label="{{ __('bonlivraison.quantity') }}" role="cell">{{ $item->quantity }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                @if($bonLivraison->note)
                    <p class="mt-3"><span class="fw-bold">{{ __('bonlivraison.note') }}:</span> {{ $bonLivraison->note }}</p>
                @endif
            </div>
        </div>
    </div>
@endsection
