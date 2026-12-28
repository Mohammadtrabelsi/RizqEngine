@extends('layouts.app')

@section('title', __('stockexit.exit_details'))

@section('content')
    <x-report.page class="grid-cols-1">
        @include('utils.alerts')

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="m-0 me-2 font-mono !text-xl font-semibold">{{ $stockExit->reference }}</h2>
                @include('stockexit.partials.status', ['data' => $stockExit])
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                @can('create_stock_entries')
                    @if($stockExit->status !== \App\Models\StockExit::STATUS_CLOSED)
                        <a href="{{ route('stock-entries.create', $stockExit->id) }}" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-down"></i> {{ __('stockexit.declare_return') }}
                        </a>
                    @endif
                @endcan
            </div>
        </div>
        <x-report.panel :title="__('app.general_information')">
            <dl class="m-0 grid gap-x-10 gap-y-2 px-5 py-4 text-sm md:grid-cols-2">
                    <x-doc.row :label="__('stockexit.date')">{{ \Illuminate\Support\Carbon::parse($stockExit->date)->format('d M, Y') }}</x-doc.row>
                    <x-doc.row :label="__('stockexit.reason')">{{ $stockExit->reason ?: '—' }}</x-doc.row>
                    <x-doc.row :label="__('stockexit.destination')">{{ $stockExit->destination ?: '—' }}</x-doc.row>
                    <x-doc.row :label="__('stockexit.responsible')">{{ $stockExit->responsible ?: '—' }}</x-doc.row>
                    <x-doc.row :label="__('stockexit.driver')">{{ $stockExit->driver?->name ?: '—' }}</x-doc.row>
                    <x-doc.row :label="__('stockexit.vehicle')">{{ $stockExit->vehicle?->label ?: '—' }}</x-doc.row>
                    <x-doc.row :label="__('stockexit.kind')">{{ $stockExit->isConsignment() ? __('stockexit.kind_consignment') : __('stockexit.kind_standard') }}</x-doc.row>
                    @if($stockExit->isConsignment())
                        <x-doc.row :label="__('stockexit.consignee')">{{ $stockExit->customer?->customer_name ?: '—' }}</x-doc.row>
                    @endif
            </dl>
        </x-report.panel>
        <x-report.panel :title="__('general.products')">
            <div class="overflow-x-auto max-md:p-3">
                    <x-ui.view-toggle />
                    <div class="data-list" role="table">
                        <div class="dl-head" role="rowgroup">
                            <div class="dl-row" role="row">
                                <div class="dl-th" role="columnheader">{{ __('product.code') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('product.name') }}</div>
                                <div class="dl-th !text-end font-mono" role="columnheader">{{ __('stockexit.quantity_out') }}</div>
                                <div class="dl-th !text-end font-mono" role="columnheader">{{ __('stockexit.quantity_returned') }}</div>
                                @if($stockExit->isConsignment())
                                    <div class="dl-th !text-end font-mono" role="columnheader">{{ __('stockexit.quantity_sold') }}</div>
                                @else
                                    <div class="dl-th !text-end font-mono" role="columnheader">{{ __('stockexit.quantity_lost') }}</div>
                                    <div class="dl-th !text-end font-mono" role="columnheader">{{ __('stockexit.quantity_outstanding') }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="dl-body" role="rowgroup">
                            @foreach($stockExit->details as $detail)
                                <div class="dl-row" role="row">
                                    <div class="dl-td" data-label="{{ __('product.code') }}" role="cell">{{ $detail->product->product_code }}</div>
                                    <div class="dl-td" data-label="{{ __('product.name') }}" role="cell">{{ translatable_string($detail->product->product_name) }}</div>
                                    <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_out') }}" role="cell">{{ $detail->quantity }}</div>
                                    <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_returned') }}" role="cell">{{ $detail->returned_quantity }}</div>
                                    @if($stockExit->isConsignment())
                                        <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_sold') }}" role="cell">{{ $detail->sold_quantity }}</div>
                                    @else
                                        <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_lost') }}" role="cell">{{ $detail->lost_quantity }}</div>
                                        <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_outstanding') }}" role="cell">{{ $detail->outstanding_quantity }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="dl-foot" role="rowgroup">
                            <div class="dl-row font-semibold" role="row">
                                <div class="dl-td dl-full !text-end font-mono" role="cell">{{ __('stockexit.total') }}</div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('product.name') }}" role="cell">{{ $stockExit->details->sum('quantity') }}</div>
                                <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_out') }}" role="cell">{{ $stockExit->details->sum('returned_quantity') }}</div>
                                @if($stockExit->isConsignment())
                                    <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_returned') }}" role="cell">{{ $stockExit->details->sum('sold_quantity') }}</div>
                                @else
                                    <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_sold') }}" role="cell">{{ $stockExit->details->sum('lost_quantity') }}</div>
                                    <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_lost') }}" role="cell">{{ $stockExit->details->sum('outstanding_quantity') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
        </x-report.panel>

        @if($stockExit->note)
            <x-report.panel :title="__('stockexit.note')">
                <p class="m-0 whitespace-pre-line px-5 py-4 text-sm text-body">{{ $stockExit->note }}</p>
            </x-report.panel>
        @endif

        @if($stockExit->entries->isNotEmpty())
            <x-report.panel :title="__('stockexit.linked_entries')">
                <x-ui.view-toggle />
                <ul class="data-grid m-0 list-none divide-y divide-hairline p-0 text-sm">
                    @foreach($stockExit->entries as $entry)
                        <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                            <a href="{{ route('stock-entries.show', $entry->id) }}" class="font-mono font-semibold">{{ $entry->reference }}</a>
                            <span class="flex flex-wrap items-center gap-2 text-body">
                                @if($entry->sale)
                                    <a href="{{ route('sales.show', $entry->sale_id) }}" class="no-underline">
                                        <x-report.badge tone="accent"><i class="bi bi-receipt"></i> {{ __('stockexit.generated_invoice') }}: {{ $entry->sale->reference }}</x-report.badge>
                                    </a>
                                @endif
                                {{ \Illuminate\Support\Carbon::parse($entry->date)->format('d M, Y') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </x-report.panel>
        @endif
    </x-report.page>
@endsection
