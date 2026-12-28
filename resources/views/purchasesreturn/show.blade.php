@extends('layouts.app')

@section('title', __('purchase-returns.purchase_returns'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="m-0 me-2 font-mono !text-xl font-semibold">{{ $purchase_return->reference }}</h2>
                <x-state-badge :state="$purchase_return->status" />
                <x-state-badge :state="$purchase_return->payment_status" />
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                <a target="_blank" class="btn btn-secondary" href="{{ route('purchase-returns.pdf', $purchase_return->id) }}">
                    <i class="bi bi-printer"></i> {{ __('purchase-returns.print') }}
                </a>
                <a target="_blank" class="btn btn-primary" href="{{ route('purchase-returns.pdf', $purchase_return->id) }}">
                    <i class="bi bi-save"></i> {{ __('purchase-returns.save') }}
                </a>
            </div>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            <x-doc.party :title="__('sales.company_info')" :name="settings()->company_name" :address="settings()->company_address" :email="settings()->company_email" :phone="settings()->company_phone" />
            <x-doc.party :title="__('purchase-returns.supplier_info')" :name="$supplier->supplier_name" :address="$supplier->address" :email="$supplier->supplier_email" :phone="$supplier->supplier_phone" />
            <x-report.panel :title="__('purchase-returns.invoice_info')">
                <dl class="m-0 space-y-1 px-5 py-4 text-sm">
                    <x-doc.row :label="__('purchase-returns.invoice')"><span class="font-mono font-semibold">{{ 'INV/'.$purchase_return->reference }}</span></x-doc.row>
                    <x-doc.row :label="__('common.date')">{{ \Carbon\Carbon::parse($purchase_return->date)->format('d M, Y') }}</x-doc.row>
                    <x-doc.row :label="__('purchase-returns.status')">{{ $purchase_return->status }}</x-doc.row>
                    <x-doc.row :label="__('purchase-returns.payment_status')">{{ $purchase_return->payment_status }}</x-doc.row>
                </dl>
            </x-report.panel>
        </div>
        <x-doc.items :items="$purchase_return->purchaseReturnDetails" />
        <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_380px]">
            <div>
                @if($purchase_return->note)
                    <x-report.panel :title="__('purchase.note')">
                        <p class="m-0 whitespace-pre-line px-5 py-4 text-sm text-body">{{ $purchase_return->note }}</p>
                    </x-report.panel>
                @endif
            </div>
            <x-report.panel>
                <dl class="m-0 divide-y divide-hairline text-sm">
                    <x-doc.row class="px-5 py-3" :label="__('sales.discount').' ('.$purchase_return->discount_percentage.'%)'"><span class="font-mono">{{ format_currency($purchase_return->discount_amount) }}</span></x-doc.row>
                    <x-doc.row class="px-5 py-3" :label="__('sales.tax').' ('.$purchase_return->tax_percentage.'%)'"><span class="font-mono">{{ format_currency($purchase_return->tax_amount) }}</span></x-doc.row>
                    <x-doc.row class="px-5 py-3" :label="__('purchase-returns.shipping')"><span class="font-mono">{{ format_currency($purchase_return->shipping_amount) }}</span></x-doc.row>
                    <x-doc.row class="items-center bg-canvas px-5 py-4" :label="__('purchase-returns.grand_total')"><span class="font-mono text-xl font-semibold">{{ format_currency($purchase_return->total_amount) }}</span></x-doc.row>
                </dl>
            </x-report.panel>
        </div>
    </x-report.page>
@endsection
