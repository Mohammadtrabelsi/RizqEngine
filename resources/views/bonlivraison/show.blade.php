@extends('layouts.app')

@section('title', __('bonlivraison.details'))

@section('content')
    <x-report.page class="grid-cols-1">
        @include('utils.alerts')

        <x-document-chain
            current="bon_livraison"
            :quotation="optional($bonLivraison->commande)->quotation ?? optional(optional($bonLivraison->commande)->bonCommande)->quotation"
            :bon-commande="optional($bonLivraison->commande)->bonCommande"
            :commande="$bonLivraison->commande"
            :bon-livraison="$bonLivraison"
            :sale="$bonLivraison->sale" />

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="m-0 me-2 font-mono !text-xl font-semibold">{{ $bonLivraison->reference }}</h2>
                @include('bonlivraison.partials.status', ['data' => $bonLivraison])
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                @if($bonLivraison->status === \App\Models\BonLivraison::STATUS_PENDING)
                    @can('deliver_bon_livraisons')
                        <form class="m-0" action="{{ route('bon-livraisons.deliver', $bonLivraison->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary"><i class="bi bi-truck"></i> {{ __('bonlivraison.mark-delivered') }}</button>
                        </form>
                    @endcan
                @endif
                @if(! $bonLivraison->isInvoiced())
                    @can('convert_bon_livraisons')
                        <form class="m-0" action="{{ route('bon-livraisons.convert', $bonLivraison->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success"><i class="bi bi-receipt"></i> {{ __('bonlivraison.generate-facture') }}</button>
                        </form>
                    @endcan
                @endif
            </div>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            <x-doc.party :title="__('sales.company_info')" :name="settings()->company_name" :address="settings()->company_address" :email="settings()->company_email" :phone="settings()->company_phone" />
            <x-doc.party :title="__('bonlivraison.customer_info')" :name="$customer->customer_name" :address="$customer->address" :email="$customer->customer_email" :phone="$customer->customer_phone" />
            <x-report.panel :title="__('bonlivraison.delivery_info')">
                <dl class="m-0 space-y-1 px-5 py-4 text-sm">
                    <x-doc.row :label="__('bonlivraison.reference')"><span class="font-mono font-semibold">{{ $bonLivraison->reference }}</span></x-doc.row>
                    <x-doc.row :label="__('bonlivraison.date')">{{ $bonLivraison->date }}</x-doc.row>
                    <x-doc.row :label="__('bonlivraison.status_label')">{{ __('bonlivraison.status_'.$bonLivraison->status) }}</x-doc.row>
                </dl>
            </x-report.panel>
        </div>
        <x-report.panel :title="__('general.products')">
            <div class="overflow-x-auto max-md:p-3">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('bonlivraison.product') }}</th>
                            <th scope="col">{{ __('bonlivraison.code') }}</th>
                            <th scope="col" class="!text-end">{{ __('bonlivraison.quantity') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bonLivraison->bonLivraisonDetails as $item)
                            <tr>
                                <td class="font-semibold" data-label="{{ __('bonlivraison.product') }}">{{ $item->product_name }}</td>
                                <td class="font-mono" data-label="{{ __('bonlivraison.code') }}">{{ $item->product_code }}</td>
                                <td class="!text-end font-mono font-semibold" data-label="{{ __('bonlivraison.quantity') }}">{{ $item->quantity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-report.panel>

        @if($bonLivraison->note)
            <x-report.panel :title="__('bonlivraison.note')">
                <p class="m-0 whitespace-pre-line px-5 py-4 text-sm text-body">{{ $bonLivraison->note }}</p>
            </x-report.panel>
        @endif
    </x-report.page>
@endsection
