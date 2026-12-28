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
                <a target="_blank" class="btn btn-secondary" href="{{ route('purchases.pdf', $purchase->id) }}">
                    <i class="bi bi-printer"></i> {{ __('common.print') }}
                </a>
                <a target="_blank" class="btn btn-primary" href="{{ route('purchases.pdf', $purchase->id) }}">
                    <i class="bi bi-save"></i> {{ __('common.save') }}
                </a>
                @if($purchase->withholding_amount > 0)
                    <a target="_blank" class="btn btn-outline" href="{{ route('purchases.withholding-certificate', $purchase->id) }}">
                        <i class="bi bi-file-earmark-text"></i> {{ __('withholding.certificate') }}
                    </a>
                @endif
            </div>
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
            <div>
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
