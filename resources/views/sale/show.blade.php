@extends('layouts.app')

@section('title', __('sales.details'))

@section('content')
    <x-report.page class="grid-cols-1">
        @if($sale->bonLivraison)
            <x-document-chain current="sale" :quotation="optional(optional($sale->bonLivraison)->commande)->quotation ?? optional(optional(optional($sale->bonLivraison)->commande)->bonCommande)->quotation" :bon-commande="optional(optional($sale->bonLivraison)->commande)->bonCommande" :commande="optional($sale->bonLivraison)->commande" :bon-livraison="$sale->bonLivraison" :sale="$sale" />
        @elseif($sale->commande)
            <x-document-chain current="sale" :quotation="optional(optional($sale->commande->bonCommande))->quotation ?? optional($sale->commande)->quotation" :bon-commande="optional($sale->commande)->bonCommande" :commande="$sale->commande" :sale="$sale" />
        @endif
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="m-0 me-2 font-mono !text-xl font-semibold">{{ $sale->reference }}</h2>
                <x-state-badge :state="$sale->status" />
                <x-state-badge :state="$sale->payment_status" />
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                <a target="_blank" class="btn btn-secondary" href="{{ route('sales.pdf', $sale->id) }}">
                    <i class="bi bi-printer"></i> {{ __('common.print') }}
                </a>
                <a target="_blank" class="btn btn-primary" href="{{ route('sales.pdf', $sale->id) }}">
                    <i class="bi bi-save"></i> {{ __('common.save') }}
                </a>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <x-report.panel :title="__('sales.company_info')">
                <div class="space-y-1 px-5 py-4 text-sm text-body">
                    <div class="font-semibold text-ink">{{ settings()->company_name }}</div>
                    <div>{{ settings()->company_address }}</div>
                    <div>{{ __('common.email') }}: {{ settings()->company_email }}</div>
                    <div>{{ __('common.phone') }}: {{ settings()->company_phone }}</div>
                </div>
            </x-report.panel>

            <x-report.panel :title="__('sales.customer_info')">
                <div class="space-y-1 px-5 py-4 text-sm text-body">
                    <div class="font-semibold text-ink">{{ $customer->customer_name }}</div>
                    <div>{{ $customer->address }}</div>
                    <div>{{ __('common.email') }}: {{ $customer->customer_email }}</div>
                    <div>{{ __('common.phone') }}: {{ $customer->customer_phone }}</div>
                </div>
            </x-report.panel>

            <x-report.panel :title="__('sales.invoice_info')">
                <dl class="m-0 space-y-1 px-5 py-4 text-sm">
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('sales.invoice') }}</dt><dd class="m-0 font-mono font-semibold">INV/{{ $sale->reference }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('common.date') }}</dt><dd class="m-0">{{ \Carbon\Carbon::parse($sale->date)->format('d M, Y') }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('sales.status') }}</dt><dd class="m-0">{{ $sale->status }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('sales.payment_status') }}</dt><dd class="m-0">{{ $sale->payment_status }}</dd></div>
                </dl>
            </x-report.panel>
        </div>

        <x-report.panel :title="__('general.products')">
            <div class="overflow-x-auto">
                <x-ui.view-toggle />
                <div class="data-list" role="table">
                    <div class="dl-head" role="rowgroup">
                        <div class="dl-row" role="row">
                            <div class="dl-th" role="columnheader">#</div>
                            <div class="dl-th" role="columnheader">{{ __('general.product') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('sales.net_unit_price') }}</div>
                            <div class="dl-th !text-center" role="columnheader">{{ __('sales.quantity') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('sales.discount') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('sales.tax') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('sales.sub_total') }}</div>
                        </div>
                    </div>
                    <div class="dl-body" role="rowgroup">
                        @foreach($sale->saleDetails as $item)
                            <div class="dl-row" role="row">
                                <div class="dl-td" data-label="#" role="cell">{{ $loop->iteration }}</div>
                                <div class="dl-td" data-label="{{ __('general.product') }}" role="cell">
                                    <div>
                                        <div class="font-semibold">{{ $item->product_name }}</div>
                                        <span class="font-mono text-[11px] text-body">{{ $item->product_code }}</span>
                                    </div>
                                </div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('sales.net_unit_price') }}" role="cell">{{ format_currency($item->unit_price) }}</div>
                                <div class="dl-td !text-center font-mono" data-label="{{ __('sales.quantity') }}" role="cell">{{ $item->quantity }}</div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('sales.discount') }}" role="cell">{{ format_currency($item->product_discount_amount) }}</div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('sales.tax') }}" role="cell">{{ format_currency($item->product_tax_amount) }}</div>
                                <div class="dl-td !text-end font-mono font-semibold" data-label="{{ __('sales.sub_total') }}" role="cell">{{ format_currency($item->sub_total) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </x-report.panel>

        <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_380px]">
            <div>
                @if($sale->note)
                    <x-report.panel :title="__('sales.note')">
                        <p class="m-0 whitespace-pre-line px-5 py-4 text-sm text-body">{{ $sale->note }}</p>
                    </x-report.panel>
                @endif
            </div>
            <x-report.panel>
                <dl class="m-0 divide-y divide-hairline text-sm">
                    <div class="flex justify-between gap-3 px-5 py-3"><dt class="font-normal text-body">{{ __('sales.discount') }} ({{ $sale->discount_percentage }}%)</dt><dd class="m-0 font-mono">{{ format_currency($sale->discount_amount) }}</dd></div>
                    <div class="flex justify-between gap-3 px-5 py-3"><dt class="font-normal text-body">{{ __('sales.tax') }} ({{ $sale->tax_percentage }}%)</dt><dd class="m-0 font-mono">{{ format_currency($sale->tax_amount) }}</dd></div>
                    <div class="flex justify-between gap-3 px-5 py-3"><dt class="font-normal text-body">{{ __('sales.shipping') }}</dt><dd class="m-0 font-mono">{{ format_currency($sale->shipping_amount) }}</dd></div>
                    <div class="flex items-center justify-between gap-3 bg-canvas px-5 py-4"><dt class="font-semibold">{{ __('sales.grand_total') }}</dt><dd class="m-0 font-mono text-xl font-semibold">{{ format_currency($sale->total_amount) }}</dd></div>
                </dl>
            </x-report.panel>
        </div>
    </x-report.page>
@endsection
