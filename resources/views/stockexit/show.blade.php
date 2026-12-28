@extends('layouts.app')

@section('title', __('stockexit.exit_details'))

@section('content')
    <div class="container-fluid">
        @include('utils.alerts')
        <div class="card">
            <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-semibold text-slate-900 rounded-t-xl d-flex flex-wrap align-items-center">
                <div>
                    {{ __('stockexit.bon_de_sortie') }} — {{ __('stockexit.reference') }}: <strong>{{ $stockExit->reference }}</strong>
                    @include('stockexit.partials.status', ['data' => $stockExit])
                </div>
                <div class="mfs-auto d-print-none">
                    @can('create_stock_entries')
                        @if($stockExit->status !== \App\Models\StockExit::STATUS_CLOSED)
                            <a href="{{ route('stock-entries.create', $stockExit->id) }}" class="btn btn-sm btn-success">
                                <i class="bi bi-box-arrow-in-down"></i> {{ __('stockexit.declare_return') }}
                            </a>
                        @endif
                    @endcan
                </div>
            </div>
            <div class="flex-auto p-2">
                <div class="row mb-4">
                    <div class="col-md-3"><span class="fw-bold d-block">{{ __('stockexit.date') }}</span>{{ \Illuminate\Support\Carbon::parse($stockExit->date)->format('d M, Y') }}</div>
                    <div class="col-md-3"><span class="fw-bold d-block">{{ __('stockexit.reason') }}</span>{{ $stockExit->reason ?: '—' }}</div>
                    <div class="col-md-3"><span class="fw-bold d-block">{{ __('stockexit.destination') }}</span>{{ $stockExit->destination ?: '—' }}</div>
                    <div class="col-md-3"><span class="fw-bold d-block">{{ __('stockexit.responsible') }}</span>{{ $stockExit->responsible ?: '—' }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3"><span class="fw-bold d-block">{{ __('stockexit.driver') }}</span>{{ $stockExit->driver?->name ?: '—' }}</div>
                    <div class="col-md-3"><span class="fw-bold d-block">{{ __('stockexit.vehicle') }}</span>{{ $stockExit->vehicle?->label ?: '—' }}</div>
                    <div class="col-md-3"><span class="fw-bold d-block">{{ __('stockexit.kind') }}</span>{{ $stockExit->isConsignment() ? __('stockexit.kind_consignment') : __('stockexit.kind_standard') }}</div>
                    @if($stockExit->isConsignment())
                        <div class="col-md-3"><span class="fw-bold d-block">{{ __('stockexit.consignee') }}</span>{{ $stockExit->customer?->customer_name ?: '—' }}</div>
                    @endif
                </div>

                <div class="block w-full overflow-x-auto">
                    <x-ui.view-toggle />
                    <div class="data-list" role="table">
                        <div class="dl-head" role="rowgroup">
                            <div class="dl-row" role="row">
                                <div class="dl-th" role="columnheader">{{ __('product.code') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('product.name') }}</div>
                                <div class="dl-th text-end" role="columnheader">{{ __('stockexit.quantity_out') }}</div>
                                <div class="dl-th text-end" role="columnheader">{{ __('stockexit.quantity_returned') }}</div>
                                @if($stockExit->isConsignment())
                                    <div class="dl-th text-end" role="columnheader">{{ __('stockexit.quantity_sold') }}</div>
                                @else
                                    <div class="dl-th text-end" role="columnheader">{{ __('stockexit.quantity_lost') }}</div>
                                    <div class="dl-th text-end" role="columnheader">{{ __('stockexit.quantity_outstanding') }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="dl-body" role="rowgroup">
                            @foreach($stockExit->details as $detail)
                                <div class="dl-row" role="row">
                                    <div class="dl-td" data-label="{{ __('product.code') }}" role="cell">{{ $detail->product->product_code }}</div>
                                    <div class="dl-td" data-label="{{ __('product.name') }}" role="cell">{{ translatable_string($detail->product->product_name) }}</div>
                                    <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_out') }}" role="cell">{{ $detail->quantity }}</div>
                                    <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_returned') }}" role="cell">{{ $detail->returned_quantity }}</div>
                                    @if($stockExit->isConsignment())
                                        <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_sold') }}" role="cell">{{ $detail->sold_quantity }}</div>
                                    @else
                                        <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_lost') }}" role="cell">{{ $detail->lost_quantity }}</div>
                                        <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_outstanding') }}" role="cell">{{ $detail->outstanding_quantity }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="dl-foot" role="rowgroup">
                            <div class="dl-row fw-bold border-t-2 border-slate-300" role="row">
                                <div class="dl-td dl-full text-end" role="cell">{{ __('stockexit.total') }}</div>
                                <div class="dl-td text-end" data-label="{{ __('product.name') }}" role="cell">{{ $stockExit->details->sum('quantity') }}</div>
                                <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_out') }}" role="cell">{{ $stockExit->details->sum('returned_quantity') }}</div>
                                @if($stockExit->isConsignment())
                                    <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_returned') }}" role="cell">{{ $stockExit->details->sum('sold_quantity') }}</div>
                                @else
                                    <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_sold') }}" role="cell">{{ $stockExit->details->sum('lost_quantity') }}</div>
                                    <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_lost') }}" role="cell">{{ $stockExit->details->sum('outstanding_quantity') }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                @if($stockExit->note)
                    <p class="mt-3"><span class="fw-bold">{{ __('stockexit.note') }}:</span> {{ $stockExit->note }}</p>
                @endif
            </div>
        </div>

        @if($stockExit->entries->isNotEmpty())
            <div class="card mt-4">
                <div class="flex-auto p-2">
                    <h5 class="mb-3">{{ __('stockexit.linked_entries') }}</h5>
                    <ul class="list-group">
                        @foreach($stockExit->entries as $entry)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <a href="{{ route('stock-entries.show', $entry->id) }}">{{ $entry->reference }}</a>
                                <span>
                                    @if($entry->sale)
                                        <a href="{{ route('sales.show', $entry->sale_id) }}" class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-info text-dark text-decoration-none me-2">
                                            <i class="bi bi-receipt"></i> {{ __('stockexit.generated_invoice') }}: {{ $entry->sale->reference }}
                                        </a>
                                    @endif
                                    {{ \Illuminate\Support\Carbon::parse($entry->date)->format('d M, Y') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
@endsection
