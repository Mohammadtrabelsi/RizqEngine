@extends('layouts.app')

@section('title', __('purchase.purchase_details'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="m-0 me-2 font-mono !text-xl font-semibold">{{ $purchase->reference }}</h2>
                <x-state-badge :state="$purchase->status" />
                <x-state-badge :state="$purchase->payment_status" />
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                <a href="{{ route('purchases.index') }}" class="btn btn-outline">
                    <i class="bi bi-arrow-left"></i> {{ __('app.back') }}
                </a>
                <a target="_blank" class="btn btn-secondary" href="{{ route('purchases.pdf', $purchase->id) }}">
                    <i class="bi bi-printer"></i> {{ __('common.print') }}
                </a>
                <a target="_blank" class="btn btn-secondary" href="{{ route('purchases.pdf', $purchase->id) }}">
                    <i class="bi bi-save"></i> {{ __('common.save') }}
                </a>
                @if($purchase->withholding_amount > 0)
                    <a target="_blank" class="btn btn-outline" href="{{ route('purchases.withholding-certificate', $purchase->id) }}">
                        <i class="bi bi-file-earmark-text"></i> {{ __('withholding.certificate') }}
                    </a>
                @endif
                @can('edit_purchases')
                    <a href="{{ route('purchases.edit', $purchase->id) }}" class="btn btn-outline">
                        <i class="bi bi-pencil"></i> {{ __('purchase.edit_purchase') }}
                    </a>
                @endcan
                @can('access_purchase_payments')
                    @if($purchase->due_amount > 0)
                        <a href="{{ route('purchase-payments.create', $purchase->id) }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg"></i> {{ __('purchase.add_payment') }}
                        </a>
                    @endif
                @endcan
            </div>
        </div>

        {{-- Key figures --}}
        <div class="grid gap-4 md:grid-cols-3">
            <x-kpi-card :label="__('purchase.total')" :value="format_currency($purchase->total_amount)" />
            <x-kpi-card :label="__('purchase.paid')" :value="format_currency($purchase->paid_amount)" />
            <x-kpi-card :label="__('purchase.due')" :value="format_currency($purchase->due_amount)" :tone="$purchase->due_amount > 0 ? 'warn' : 'default'" />
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <x-doc.party :title="__('sales.company_info')" :name="settings()->company_name" :address="settings()->company_address" :email="settings()->company_email" :phone="settings()->company_phone" />
            <x-doc.party :title="__('purchase.supplier_info')" :name="$supplier->supplier_name" :address="$supplier->address" :email="$supplier->supplier_email" :phone="$supplier->supplier_phone" />
            <x-report.panel :title="__('purchase.invoice_info')">
                <dl class="m-0 space-y-1 px-5 py-4 text-sm">
                    <x-doc.row :label="__('purchase.invoice_number')"><span class="font-mono font-semibold">{{ 'INV/'.$purchase->reference }}</span></x-doc.row>
                    <x-doc.row :label="__('common.date')">{{ \Carbon\Carbon::parse($purchase->date)->format('d M, Y') }}</x-doc.row>
                    @if($purchase->warehouse)
                        <x-doc.row :label="__('warehouses.warehouse')">{{ $purchase->warehouse->name }}</x-doc.row>
                    @endif
                    <x-doc.row :label="__('purchase.status')">{{ $purchase->status }}</x-doc.row>
                    <x-doc.row :label="__('purchase.payment_status')">{{ $purchase->payment_status }}</x-doc.row>
                </dl>
            </x-report.panel>
        </div>
        <x-doc.items :items="$purchase->purchaseDetails" />
        <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_380px]">
            <div class="grid min-w-0 grid-cols-1 gap-4">
                @can('access_purchase_payments')
                    <x-report.panel :title="__('purchase.payments').' ('.$purchase->purchasePayments->count().')'">
                        <div class="overflow-x-auto max-md:p-3">
                            <x-ui.view-toggle />
                            <div class="data-list" role="table">
                                <div class="dl-head" role="rowgroup">
                                    <div class="dl-row" role="row">
                                        <div class="dl-th" role="columnheader">{{ __('purchase.date') }}</div>
                                        <div class="dl-th" role="columnheader">{{ __('purchase.reference') }}</div>
                                        <div class="dl-th" role="columnheader">{{ __('purchase.payment_method') }}</div>
                                        <div class="dl-th !text-end" role="columnheader">{{ __('purchase.amount') }}</div>
                                        <div class="dl-th print:hidden" role="columnheader"></div>
                                    </div>
                                </div>
                                <div class="dl-body" role="rowgroup">
                                    @forelse($purchase->purchasePayments as $payment)
                                        <div class="dl-row" role="row">
                                            <div class="dl-td" data-label="{{ __('purchase.date') }}" role="cell">{{ $payment->date }}</div>
                                            <div class="dl-td font-mono font-semibold" data-label="{{ __('purchase.reference') }}" role="cell">{{ $payment->reference }}</div>
                                            <div class="dl-td" data-label="{{ __('purchase.payment_method') }}" role="cell">{{ $payment->payment_method ?: '—' }}</div>
                                            <div class="dl-td !text-end font-mono" data-label="{{ __('purchase.amount') }}" role="cell">{{ format_currency($payment->amount) }}</div>
                                            <div class="dl-td !text-end print:hidden" role="cell">
                                                <a href="{{ route('purchase-payments.edit', [$purchase->id, $payment->id]) }}" class="btn btn-outline btn-sm" title="{{ __('purchase.edit') }}"><i class="bi bi-pencil"></i></a>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="dl-row" role="row"><div class="dl-td dl-full report-empty" role="cell">{{ __('supplier.no_payments') }}</div></div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </x-report.panel>
                @endcan
                @if($purchase->note)
                    <x-report.panel :title="__('purchase.note')">
                        <p class="m-0 whitespace-pre-line px-5 py-4 text-sm text-body">{{ $purchase->note }}</p>
                    </x-report.panel>
                @endif
            </div>
            <x-report.panel>
                <dl class="m-0 divide-y divide-hairline text-sm">
                    <x-doc.row class="px-5 py-3" :label="__('sales.discount').' ('.$purchase->discount_percentage.'%)'"><span class="font-mono">{{ format_currency($purchase->discount_amount) }}</span></x-doc.row>
                    <x-doc.row class="px-5 py-3" :label="__('sales.tax').' ('.$purchase->tax_percentage.'%)'"><span class="font-mono">{{ format_currency($purchase->tax_amount) }}</span></x-doc.row>
                    <x-doc.row class="px-5 py-3" :label="__('purchase.shipping')"><span class="font-mono">{{ format_currency($purchase->shipping_amount) }}</span></x-doc.row>
                    <x-doc.row class="items-center bg-canvas px-5 py-4" :label="__('withholding.total_ttc')"><span class="font-mono text-xl font-semibold">{{ format_currency($purchase->total_amount) }}</span></x-doc.row>
                    @if($purchase->withholding_amount > 0)
                        @foreach($purchase->withholdingTaxes as $line)
                            <x-doc.row class="px-5 py-3" :label="$line->name.' ('.rtrim(rtrim(number_format($line->rate, 3), '0'), '.').'%)'"><span class="font-mono">(-) {{ format_currency($line->amount) }}</span></x-doc.row>
                        @endforeach
                        <x-doc.row class="bg-canvas px-5 py-4 font-semibold" :label="__('withholding.net_payable')"><span class="font-mono">{{ format_currency($purchase->net_payable) }}</span></x-doc.row>
                    @endif
                </dl>
            </x-report.panel>
        </div>
    </x-report.page>
@endsection
