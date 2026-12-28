@extends('layouts.app')

@section('title', __('quotations.quotation_details'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="m-0 me-2 font-mono !text-xl font-semibold">{{ $quotation->reference }}</h2>
                <x-state-badge :state="$quotation->status" />
                            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                <a target="_blank" class="btn btn-secondary" href="{{ route('quotations.pdf', $quotation->id) }}">
                    <i class="bi bi-printer"></i> {{ __('quotations.print') }}
                </a>
                <a target="_blank" class="btn btn-primary" href="{{ route('quotations.pdf', $quotation->id) }}">
                    <i class="bi bi-save"></i> {{ __('quotations.save') }}
                </a>
            </div>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            <x-doc.party :title="__('sales.company_info')" :name="settings()->company_name" :address="settings()->company_address" :email="settings()->company_email" :phone="settings()->company_phone" />
            <x-doc.party :title="__('quotations.customer_info')" :name="$customer->customer_name" :address="$customer->address" :email="$customer->customer_email" :phone="$customer->customer_phone" />
            <x-report.panel :title="__('quotations.invoice_info')">
                <dl class="m-0 space-y-1 px-5 py-4 text-sm">
                    <x-doc.row :label="__('quotations.invoice')"><span class="font-mono font-semibold">{{ 'INV/'.$quotation->reference }}</span></x-doc.row>
                    <x-doc.row :label="__('common.date')">{{ \Carbon\Carbon::parse($quotation->date)->format('d M, Y') }}</x-doc.row>
                    <x-doc.row :label="__('quotations.status')">{{ $quotation->status }}</x-doc.row>
                </dl>
            </x-report.panel>
        </div>
        <x-doc.items :items="$quotation->quotationDetails" />
        <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_380px]">
            <div>
                @if($quotation->note)
                    <x-report.panel :title="__('sales.note')">
                        <p class="m-0 whitespace-pre-line px-5 py-4 text-sm text-body">{{ $quotation->note }}</p>
                    </x-report.panel>
                @endif
            </div>
            <x-report.panel>
                <dl class="m-0 divide-y divide-hairline text-sm">
                    <x-doc.row class="px-5 py-3" :label="__('sales.discount').' ('.$quotation->discount_percentage.'%)'"><span class="font-mono">{{ format_currency($quotation->discount_amount) }}</span></x-doc.row>
                    <x-doc.row class="px-5 py-3" :label="__('sales.tax').' ('.$quotation->tax_percentage.'%)'"><span class="font-mono">{{ format_currency($quotation->tax_amount) }}</span></x-doc.row>
                    <x-doc.row class="px-5 py-3" :label="__('quotations.shipping')"><span class="font-mono">{{ format_currency($quotation->shipping_amount) }}</span></x-doc.row>
                    <x-doc.row class="items-center bg-canvas px-5 py-4" :label="__('quotations.grand_total')"><span class="font-mono text-xl font-semibold">{{ format_currency($quotation->total_amount) }}</span></x-doc.row>
                </dl>
            </x-report.panel>
        </div>
    </x-report.page>
@endsection
