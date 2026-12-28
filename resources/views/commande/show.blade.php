@extends('layouts.app')

@section('title', __('commande.details'))

@section('content')
    <x-report.page class="grid-cols-1">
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

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="m-0 me-2 font-mono !text-xl font-semibold">{{ $commande->reference }}</h2>
                @include('commande.partials.status', ['data' => $commande])
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                @if($commande->status === \App\Models\Commande::STATUS_PENDING)
                    @can('confirm_commandes')
                        <form class="m-0" action="{{ route('commandes.confirm', $commande->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> {{ __('commande.confirm') }}</button>
                        </form>
                    @endcan
                @endif
        @if(! $commande->isFullyDelivered())
            @can('convert_commandes_to_bon_livraison')
                <form class="m-0" action="{{ route('commandes.convert-bon-livraison', $commande->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-info"><i class="bi bi-truck"></i> {{ __('commande.create-bon-livraison') }}</button>
                </form>
                <button type="button" class="btn btn-outline-info" data-toggle="collapse" data-target="#partial-shipping">
                    <i class="bi bi-truck"></i> {{ __('commande.create-partial-bon-livraison') }}
                </button>
            @endcan
        @endif
        @if(! $commande->hasStockExit())
            @can('convert_commandes_to_stock_exit')
                <form class="m-0" action="{{ route('commandes.convert-stock-exit', $commande->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-warning"><i class="bi bi-box-arrow-up"></i> {{ __('commande.create-stock-exit') }}</button>
                </form>
            @endcan
        @endif
        @if(! $commande->isInvoiced())
            @can('convert_commandes')
                <form class="m-0" action="{{ route('commandes.convert', $commande->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success"><i class="bi bi-receipt"></i> {{ __('commande.generate-facture') }}</button>
                </form>
            @endcan
        @endif
    </div>
</div>
<div class="grid gap-4 md:grid-cols-3">
    <x-doc.party :title="__('sales.company_info')" :name="settings()->company_name" :address="settings()->company_address" :email="settings()->company_email" :phone="settings()->company_phone" />
    <x-doc.party :title="__('commande.customer_info')" :name="$customer->customer_name" :address="$customer->address" :email="$customer->customer_email" :phone="$customer->customer_phone" />
    <x-report.panel :title="__('commande.order_info')">
        <dl class="m-0 space-y-1 px-5 py-4 text-sm">
            <x-doc.row :label="__('commande.reference')"><span class="font-mono font-semibold">{{ $commande->reference }}</span></x-doc.row>
            <x-doc.row :label="__('commande.date')">{{ $commande->date }}</x-doc.row>
            <x-doc.row :label="__('commande.status_label')">{{ __('commande.status_'.$commande->status) }}</x-doc.row>
            <x-doc.row :label="__('commande.shipping_status_label')">{{ __('commande.shipping_'.$commande->shipping_status) }}</x-doc.row>
        </dl>
    </x-report.panel>
</div>

@if($commande->bonLivraisons->isNotEmpty() || $commande->isPartiallyDelivered())
    <x-report.panel :title="__('commande.delivery_progress')">
        <div class="overflow-x-auto max-md:p-3">
            <x-ui.view-toggle />
            <div class="data-list" role="table">
                <div class="dl-head" role="rowgroup">
                    <div class="dl-row" role="row">
                        <div class="dl-th" role="columnheader">{{ __('commande.product') }}</div>
                        <div class="dl-th !text-end" role="columnheader">{{ __('commande.ordered_quantity') }}</div>
                        <div class="dl-th !text-end" role="columnheader">{{ __('commande.delivered_quantity') }}</div>
                        <div class="dl-th !text-end" role="columnheader">{{ __('commande.remaining_quantity') }}</div>
                    </div>
                </div>
                <div class="dl-body" role="rowgroup">
                    @foreach($commande->commandeDetails as $item)
                        <div class="dl-row" role="row">
                            <div class="dl-td font-semibold" data-label="{{ __('commande.product') }}" role="cell">{{ $item->product_name }}</div>
                            <div class="dl-td !text-end font-mono" data-label="{{ __('commande.ordered_quantity') }}" role="cell">{{ $item->quantity }}</div>
                            <div class="dl-td !text-end font-mono" data-label="{{ __('commande.delivered_quantity') }}" role="cell">{{ $deliveredQuantities[$item->id] ?? 0 }}</div>
                            <div class="dl-td !text-end font-mono font-semibold" data-label="{{ __('commande.remaining_quantity') }}" role="cell">{{ $remainingQuantities[$item->id] ?? 0 }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </x-report.panel>
@endif

        @if(! $commande->isFullyDelivered())
            @can('convert_commandes_to_bon_livraison')
                <div class="hidden [&.show]:block print:!hidden" id="partial-shipping">
                    <x-report.panel :title="__('commande.create-partial-bon-livraison')">
                        <div class="p-5">
                            <p class="text-[13px] text-body">{{ __('commande.partial-shipping-help') }}</p>
                            <form action="{{ route('commandes.convert-bon-livraison', $commande->id) }}" method="POST">
                                @csrf
                                <div class="overflow-x-auto">
                                    <x-ui.view-toggle />
                                    <div class="data-list" role="table">
                                        <div class="dl-head" role="rowgroup">
                                            <div class="dl-row" role="row">
                                                <div class="dl-th" role="columnheader">{{ __('commande.product') }}</div>
                                                <div class="dl-th !text-end" role="columnheader">{{ __('commande.remaining_quantity') }}</div>
                                                <div class="dl-th !text-end" style="width: 140px;" role="columnheader">{{ __('commande.to_deliver') }}</div>
                                            </div>
                                        </div>
                                        <div class="dl-body" role="rowgroup">
                                            @foreach($commande->commandeDetails as $item)
                                                @php($lineRemaining = $remainingQuantities[$item->id] ?? 0)
                                                <div class="dl-row" role="row">
                                                    <div class="dl-td" data-label="{{ __('commande.product') }}" role="cell">{{ $item->product_name }} <span class="text-body">({{ $item->product_code }})</span></div>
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
                                <button type="submit" class="btn btn-primary"><i class="bi bi-truck"></i> {{ __('commande.ship') }}</button>
                            </form>
                        </div>
                    </x-report.panel>
                </div>
            @endcan
        @endif

        <x-doc.items :items="$commande->commandeDetails" />
        <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_380px]">
            <div>
                @if($commande->note)
                    <x-report.panel :title="__('commande.note')">
                        <p class="m-0 whitespace-pre-line px-5 py-4 text-sm text-body">{{ $commande->note }}</p>
                    </x-report.panel>
                @endif
            </div>
            <x-report.panel>
                <dl class="m-0 divide-y divide-hairline text-sm">
                    <x-doc.row class="px-5 py-3" :label="__('sales.discount').' ('.$commande->discount_percentage.'%)'"><span class="font-mono">{{ format_currency($commande->discount_amount) }}</span></x-doc.row>
                    <x-doc.row class="px-5 py-3" :label="__('sales.tax').' ('.$commande->tax_percentage.'%)'"><span class="font-mono">{{ format_currency($commande->tax_amount) }}</span></x-doc.row>
                    <x-doc.row class="px-5 py-3" :label="__('commande.shipping')"><span class="font-mono">{{ format_currency($commande->shipping_amount) }}</span></x-doc.row>
                    <x-doc.row class="items-center bg-canvas px-5 py-4" :label="__('commande.grand_total')"><span class="font-mono text-xl font-semibold">{{ format_currency($commande->total_amount) }}</span></x-doc.row>
                </dl>
            </x-report.panel>
        </div>
    </x-report.page>
@endsection
