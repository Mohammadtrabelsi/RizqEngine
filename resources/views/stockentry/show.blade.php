@extends('layouts.app')

@section('title', __('stockexit.entry_details'))

@section('content')
    <x-report.page class="grid-cols-1">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="m-0 me-2 font-mono !text-xl font-semibold">{{ $stockEntry->reference }}</h2>
            </div>
            <div class="flex flex-wrap items-center gap-2 print:hidden">
                <a href="{{ route('stock-exits.show', $stockEntry->stock_exit_id) }}" class="btn btn-outline">
                    <i class="bi bi-arrow-left"></i> {{ __('app.back') }}
                </a>
            </div>
        </div>
        <x-report.panel :title="__('app.general_information')">
            <dl class="m-0 grid gap-x-10 gap-y-2 px-5 py-4 text-sm md:grid-cols-2">
                    <x-doc.row :label="__('stockexit.origin_reference')"><span class="font-mono font-semibold">{{ $stockEntry->stockExit->reference }}</span></x-doc.row>
                    <x-doc.row :label="__('stockexit.reception_date')">{{ \Illuminate\Support\Carbon::parse($stockEntry->date)->format('d M, Y') }}</x-doc.row>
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
                                <div class="dl-th !text-end font-mono" role="columnheader">{{ __('stockexit.quantity_received') }}</div>
                                <div class="dl-th !text-end font-mono" role="columnheader">{{ __('stockexit.quantity_lost') }}</div>
                                <div class="dl-th" role="columnheader">{{ __('stockexit.line_status') }}</div>
                            </div>
                        </div>
                        <div class="dl-body" role="rowgroup">
                            @foreach($stockEntry->details as $detail)
                                <div class="dl-row" role="row">
                                    <div class="dl-td" data-label="{{ __('product.code') }}" role="cell">{{ $detail->product->product_code }}</div>
                                    <div class="dl-td" data-label="{{ __('product.name') }}" role="cell">{{ translatable_string($detail->product->product_name) }}</div>
                                    <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_out') }}" role="cell">{{ $detail->quantity_out }}</div>
                                    <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_received') }}" role="cell">{{ $detail->quantity_returned }}</div>
                                    <div class="dl-td !text-end font-mono" data-label="{{ __('stockexit.quantity_lost') }}" role="cell">{{ $detail->quantity_lost }}</div>
                                    <div class="dl-td" data-label="{{ __('stockexit.line_status') }}" role="cell">
                                        @if($detail->quantity_lost === 0)
                                            <x-report.badge tone="ok">{{ __('stockexit.full_return') }}</x-report.badge>
                                        @elseif($detail->quantity_returned === 0)
                                            <x-report.badge tone="danger">{{ __('stockexit.fully_consumed') }}</x-report.badge>
                                        @else
                                            <x-report.badge tone="warn">{{ __('stockexit.partial_return') }}</x-report.badge>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
        </x-report.panel>

        @if($stockEntry->note)
            <x-report.panel :title="__('stockexit.note')">
                <p class="m-0 whitespace-pre-line px-5 py-4 text-sm text-body">{{ $stockEntry->note }}</p>
            </x-report.panel>
        @endif
    </x-report.page>
@endsection
