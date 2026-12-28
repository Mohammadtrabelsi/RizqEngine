@extends('layouts.app')

@section('title', __('boncommande.details'))

@section('content')
    <x-report.page class="grid-cols-1">
        @include('utils.alerts')

        <x-document-chain current="bon_commande" :quotation="$bonCommande->quotation" :bon-commande="$bonCommande" :commande="$bonCommande->commande" :sale="optional($bonCommande->commande)->sale" />

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="m-0 me-2 font-mono !text-xl font-semibold">{{ $bonCommande->reference }}</h2>
                <x-state-badge :state="$bonCommande->status" :label="__('boncommande.status_'.$bonCommande->status)" />
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                @if($bonCommande->status === \App\Models\BonCommande::STATUS_DRAFT)
                    @can('edit_bon_commandes')
                        <a class="btn btn-primary" href="{{ route('bon-commandes.edit', $bonCommande->id) }}">
                            <i class="bi bi-pencil"></i> {{ __('boncommande.edit') }}
                        </a>
                    @endcan
                    @can('confirm_bon_commandes')
                        <form class="m-0" action="{{ route('bon-commandes.confirm', $bonCommande->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success"><i class="bi bi-check2-circle"></i> {{ __('boncommande.confirm') }}</button>
                        </form>
                    @endcan
                @endif
                @if($bonCommande->status === \App\Models\BonCommande::STATUS_CONFIRMED)
                    @can('convert_bon_commandes')
                        <form class="m-0" action="{{ route('bon-commandes.convert', $bonCommande->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success"><i class="bi bi-arrow-right-circle"></i> {{ __('boncommande.convert-to-commande') }}</button>
                        </form>
                    @endcan
                @endif
                @if(! $bonCommande->isConverted() && ! $bonCommande->isCancelled())
                    @can('edit_bon_commandes')
                        <form class="m-0" action="{{ route('bon-commandes.cancel', $bonCommande->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning"><i class="bi bi-x-circle"></i> {{ __('boncommande.cancel') }}</button>
                        </form>
                    @endcan
                @endif
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <x-report.panel :title="__('boncommande.company_info')">
                <div class="space-y-1 px-5 py-4 text-sm text-body">
                    <div class="font-semibold text-ink">{{ settings()->company_name }}</div>
                    <div>{{ settings()->company_address }}</div>
                    <div>{{ __('boncommande.email') }}: {{ settings()->company_email }}</div>
                    <div>{{ __('boncommande.phone') }}: {{ settings()->company_phone }}</div>
                </div>
            </x-report.panel>

            <x-report.panel :title="__('boncommande.customer_info')">
                <div class="space-y-1 px-5 py-4 text-sm text-body">
                    <div class="font-semibold text-ink">{{ $customer->customer_name }}</div>
                    <div>{{ $customer->address }}</div>
                    <div>{{ __('boncommande.email') }}: {{ $customer->customer_email }}</div>
                    <div>{{ __('boncommande.phone') }}: {{ $customer->customer_phone }}</div>
                </div>
            </x-report.panel>

            <x-report.panel :title="__('boncommande.order_info')">
                <dl class="m-0 space-y-1 px-5 py-4 text-sm">
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('boncommande.reference') }}</dt><dd class="m-0 font-mono font-semibold">{{ $bonCommande->reference }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('boncommande.date') }}</dt><dd class="m-0">{{ \Carbon\Carbon::parse($bonCommande->date)->format('d M, Y') }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="font-normal text-body">{{ __('boncommande.status_label') }}</dt><dd class="m-0">{{ __('boncommande.status_'.$bonCommande->status) }}</dd></div>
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
                            <div class="dl-th !text-end" role="columnheader">{{ __('boncommande.net_unit_price') }}</div>
                            <div class="dl-th !text-center" role="columnheader">{{ __('boncommande.quantity') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('boncommande.discount') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('boncommande.tax') }}</div>
                            <div class="dl-th !text-end" role="columnheader">{{ __('boncommande.sub_total') }}</div>
                        </div>
                    </div>
                    <div class="dl-body" role="rowgroup">
                        @foreach($bonCommande->bonCommandeDetails as $item)
                            <div class="dl-row" role="row">
                                <div class="dl-td" data-label="#" role="cell">{{ $loop->iteration }}</div>
                                <div class="dl-td" data-label="{{ __('general.product') }}" role="cell">
                                    <div>
                                        <div class="font-semibold">{{ $item->product_name }}</div>
                                        <span class="font-mono text-[11px] text-body">{{ $item->product_code }}</span>
                                    </div>
                                </div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('boncommande.net_unit_price') }}" role="cell">{{ format_currency($item->unit_price) }}</div>
                                <div class="dl-td !text-center font-mono" data-label="{{ __('boncommande.quantity') }}" role="cell">{{ $item->quantity }}</div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('boncommande.discount') }}" role="cell">{{ format_currency($item->product_discount_amount) }}</div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('boncommande.tax') }}" role="cell">{{ format_currency($item->product_tax_amount) }}</div>
                                <div class="dl-td !text-end font-mono font-semibold" data-label="{{ __('boncommande.sub_total') }}" role="cell">{{ format_currency($item->sub_total) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </x-report.panel>

        <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_380px]">
            <div>
                @if($bonCommande->note)
                    <x-report.panel :title="__('boncommande.note')">
                        <p class="m-0 whitespace-pre-line px-5 py-4 text-sm text-body">{{ $bonCommande->note }}</p>
                    </x-report.panel>
                @endif
            </div>
            <x-report.panel>
                <dl class="m-0 divide-y divide-hairline text-sm">
                    <div class="flex justify-between gap-3 px-5 py-3"><dt class="font-normal text-body">{{ __('boncommande.discount') }} ({{ $bonCommande->discount_percentage }}%)</dt><dd class="m-0 font-mono">{{ format_currency($bonCommande->discount_amount) }}</dd></div>
                    <div class="flex justify-between gap-3 px-5 py-3"><dt class="font-normal text-body">{{ __('boncommande.tax') }} ({{ $bonCommande->tax_percentage }}%)</dt><dd class="m-0 font-mono">{{ format_currency($bonCommande->tax_amount) }}</dd></div>
                    <div class="flex justify-between gap-3 px-5 py-3"><dt class="font-normal text-body">{{ __('boncommande.shipping') }}</dt><dd class="m-0 font-mono">{{ format_currency($bonCommande->shipping_amount) }}</dd></div>
                    <div class="flex items-center justify-between gap-3 bg-canvas px-5 py-4"><dt class="font-semibold">{{ __('boncommande.grand_total') }}</dt><dd class="m-0 font-mono text-xl font-semibold">{{ format_currency($bonCommande->total_amount) }}</dd></div>
                </dl>
            </x-report.panel>
        </div>
    </x-report.page>
@endsection
