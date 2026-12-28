@extends('layouts.app')

@section('title', __('stockexit.entry_details'))

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="flex-auto p-2">
                <h4 class="mb-1">{{ __('stockexit.bon_dentree') }} — {{ $stockEntry->reference }}</h4>
                <ul class="list-group list-group-horizontal mb-4 flex-wrap">
                    <li class="list-group-item flex-fill"><span class="fw-bold d-block">{{ __('stockexit.origin_reference') }}</span>{{ $stockEntry->stockExit->reference }}</li>
                    <li class="list-group-item flex-fill"><span class="fw-bold d-block">{{ __('stockexit.reception_date') }}</span>{{ \Illuminate\Support\Carbon::parse($stockEntry->date)->format('d M, Y') }}</li>
                </ul>

                <div class="block w-full overflow-x-auto">
                    <x-ui.view-toggle />
                    <div class="data-list" role="table">
                        <div class="dl-head" role="rowgroup">
                            <div class="dl-row" role="row">
                                <div class="dl-th" role="columnheader">{{ __('product.code') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('product.name') }}</div>
                                <div class="dl-th text-end" role="columnheader">{{ __('stockexit.quantity_out') }}</div>
                                <div class="dl-th text-end" role="columnheader">{{ __('stockexit.quantity_received') }}</div>
                                <div class="dl-th text-end" role="columnheader">{{ __('stockexit.quantity_lost') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('stockexit.line_status') }}</div>
                            </div>
                        </div>
                        <div class="dl-body" role="rowgroup">
                            @foreach($stockEntry->details as $detail)
                                <div class="dl-row" role="row">
                                    <div class="dl-td" data-label="{{ __('product.code') }}" role="cell">{{ $detail->product->product_code }}</div>
                                    <div class="dl-td" data-label="{{ __('product.name') }}" role="cell">{{ translatable_string($detail->product->product_name) }}</div>
                                    <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_out') }}" role="cell">{{ $detail->quantity_out }}</div>
                                    <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_received') }}" role="cell">{{ $detail->quantity_returned }}</div>
                                    <div class="dl-td text-end" data-label="{{ __('stockexit.quantity_lost') }}" role="cell">{{ $detail->quantity_lost }}</div>
                                    <div class="dl-td" data-label="{{ __('stockexit.line_status') }}" role="cell">
                                        @if($detail->quantity_lost === 0)
                                            <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-success">{{ __('stockexit.full_return') }}</span>
                                        @elseif($detail->quantity_returned === 0)
                                            <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-danger">{{ __('stockexit.fully_consumed') }}</span>
                                        @else
                                            <span class="inline-block rounded-md px-1.5 py-0.5 text-xs font-semibold leading-none text-center whitespace-nowrap align-baseline bg-warning text-dark">{{ __('stockexit.partial_return') }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                @if($stockEntry->note)
                    <p class="mt-3"><span class="fw-bold">{{ __('stockexit.note') }}:</span> {{ $stockEntry->note }}</p>
                @endif

                <a href="{{ route('stock-exits.show', $stockEntry->stock_exit_id) }}" class="btn btn-secondary mt-2">{{ __('app.back') }}</a>
            </div>
        </div>
    </div>
@endsection
